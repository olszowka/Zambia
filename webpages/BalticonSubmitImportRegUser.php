<?php
// Copyright (c) 2021-2026 Peter Olszowka. All rights reserved. See copyright document for more details.
// File created by Syd Weinstein on 2021-03-11
// Start here.  Should be AJAX requests only
global $returnAjaxErrors, $return500errors;
$returnAjaxErrors = true;
$return500errors = true;
require_once('StaffCommonCode.php'); // will check for staff privileges
require('EditPermRoles_FNC.php');
// skip to below all functions

// gets data for a participant to be displayed.  Returns as XML

function import_users() {
    global $linki, $message_error, $message;
    $loggedInUserBadgeId = $_SESSION["badgeid"];
    $idsToAddarr = getArrayOfInts("idsToAdd");
    $rolesToAddArr = getArrayOfInts("rolesToAdd");
    $regdbname = REG_DBNAME;
    $conid = REG_CONID;

    if ($idsToAddarr === false || count($idsToAddarr) === 0) {
        RenderErrorAjax("No users selected to import");
        exit();
    }

    if ($rolesToAddArr === false || count($rolesToAddArr) === 0) {
        RenderErrorAjax("No roles assigned to users being imported");
        exit();
    }

    ['mayIEditAllRoles' => $mayIEditAllRoles, 'rolesIMayEditArr' => $rolesIMayEditArr] = fetchMyEditableRoles($loggedInUserBadgeId);
    if (!$mayIEditAllRoles) {
        if (count(array_diff($rolesToAddArr, $rolesIMayEditArr)) > 0) {
           RenderErrorAjax("Server configuration error: You attempting to add roles you do not have permission to add. Seek assistance.");
           exit();
        }
    }

    //error_log("ids to add arr:");
    //var_error_log($idsToAddarr);
    //error_log("roles to add arr:");
    //var_error_log($rolesToAddArr);

    $idstr = join(",", $idsToAddarr);
    $usercnt = count($idsToAddarr);

    // start the transaction
    mysqli_query_exit_on_error("START TRANSACTION;");

    // Import reg info to CongoDump
    // MySQL 5.x doesn't support ROW_NUMBER(), so it has to be faked with this kludg
    $sql = <<<EOD
INSERT INTO CongoDump (badgeid,firstname,lastname,badgename,phone,email,postaddress1,postaddress2,postcity,poststate,postzip,postcountry,regtype)
SELECT id, first_name, last_name, badge_name, phone, email_addr, address, addr_2, city, state, zip, country, IFNULL(label, 'Not Registered') AS label
FROM (
    SELECT @row_number := CASE WHEN @id = id THEN @row_number + 1 ELSE 1 END AS num,
    @id := id AS id, first_name, last_name, badge_name, phone, email_addr,
    address, addr_2, city, state, zip, country, label
    FROM (
        SELECT P.id, first_name, last_name, badge_name, phone, email_addr,
        address, addr_2, city, state, zip, country, M.label
        FROM $regdbname.perinfo P
        LEFT OUTER JOIN $regdbname.reg R ON (R.perid = P.id AND R.conid = $conid)
        LEFT OUTER JOIN $regdbname.memList M ON (R.memID = M.id AND M.conid = $conid)
        WHERE P.id IN ($idstr)
        ORDER BY P.id, M.sort_order, M.id
    ) T, (SELECT @id:=0,@row_number:=0) as ID
) T2
WHERE num = 1;
EOD;
     mysqli_query_with_error_handling($sql);
     $rows = mysqli_affected_rows($linki);

     if (is_null($rows) || $rows !== $usercnt) {
     error_log("CongoDump Insert: Rows !== usercount: rows=$rows, usercnt=$usercnt, idstr=$idstr");
         mysqli_query_with_error_handling("ROLLBACK;");
         if ($rows === -1) {
             RenderErrorAjax("Error: Database error importing users. Seek assistance.");
         } else {
             RenderErrorAjax("Error: Some of the users to be imported already exist");
         }
         exit();
     }
     // now build the participants
     $sql = <<<EOD
INSERT INTO Participants (badgeid, password, pubsname)
SELECT  id, 'invalid', badge_name
FROM $regdbname.perinfo
WHERE id IN ($idstr);
EOD;
     mysqli_query_with_error_handling($sql);
     $rows = mysqli_affected_rows($linki);
     if (is_null($rows) || $rows !== $usercnt) {
     error_log("Participants Insert: Rows !== usercount: rows=$rows, usercnt=$usercnt, idstr=$idstr");
         mysqli_query_with_error_handling("ROLLBACK;");
         RenderErrorAjax("Error: creating participants from reg import");
         exit();
     }
     // early commit, try to check DO lock error
    mysqli_query_with_error_handling("COMMIT;");
     // and add the permissions
    $sql = <<<EOD
INSERT INTO UserHasPermissionRole (badgeid, permroleid)
SELECT  id, ?
FROM $regdbname.perinfo
WHERE id IN ($idstr);
EOD;
    $paramarray = array();
    foreach ($rolesToAddArr as $id) {
        $paramarray[0] = $id;
        $rows = mysql_cmd_with_prepare($sql, 'i', $paramarray);
        if (is_null($rows) || $rows !== $usercnt) {
            //mysqli_query_with_error_handling("ROLLBACK;");
            RenderErrorAjax("Error: adding permission roles from reg import");
            exit();
        }
    }
    // all done commit the sequence
    // mysqli_query_with_error_handling("COMMIT;"); // DO issue
    $message = "<p>Users imported successfully.</p>";
?>
<div class="row mt-3">
    <div class="col-12">
        <div class="alert alert-success">
            <?php echo $message; ?>
        </div>
    </div>
</div>
<?php
}

function perform_search() {
    global $linki, $message_error;

    $regdbname = REG_DBNAME;
    $searchString = getString("searchString");
    if ($searchString == "")
        exit();
    if (is_numeric($searchString)) {
        $searchString =  mysqli_real_escape_string($linki, $searchString);
        $query["searchReg"] = <<<EOD
SELECT
    id, last_name, first_name, email_addr, badge_name, city, state, zip
FROM
    $regdbname.perinfo P
    LEFT OUTER JOIN CongoDump CD ON P.id = CD.badgeid
WHERE
    P.id = "$searchString" AND CD.badgeid IS NULL AND P.banned = 'N'
ORDER BY
    P.last_name, P.first_name
EOD;
        $xml = mysql_query_XML($query);
    } else {
        $searchString = '%' . $searchString . '%';
        $query = <<<EOD
SELECT
    id, last_name, first_name, email_addr, badge_name, city, state, zip
FROM
    $regdbname.perinfo P
    LEFT OUTER JOIN CongoDump CD ON P.id = CD.badgeid
WHERE
        (P.badge_name LIKE ?
    OR P.last_name LIKE ?
    OR P.first_name LIKE ?
    OR P.badge_name LIKE ?)
    AND CD.badgeid IS NULL AND P.banned = 'N'
ORDER BY
    P.last_name, P.first_name
EOD;
    $param_arr = array($searchString,$searchString,$searchString,$searchString);
    $result = mysqli_query_with_prepare_and_exit_on_error($query, "ssss", $param_arr);
    $xml = mysql_result_to_XML("searchReg", $result);
    }

    if (!$xml) {
        echo $message_error;
        exit();
    }
    header("Content-Type: text/html");
    $paramArray = array("userIdPrompt" => USER_ID_PROMPT);
    //echo(mb_ereg_replace("<(row|query)([^>]*/[ ]*)>", "<\\1\\2></\\1>", $xml->saveXML(), "i")); //for debugging only
    RenderXSLT('BalticonImportRegUser.xsl', $paramArray, $xml);
    exit();
}

function fetch_user_perm_roles() {
    global $message_error;
    if (may_I('EditUserPermRoles')) {
        $loggedInUserBadgeId = $_SESSION['badgeid'];
        ['mayIEditAllRoles' => $mayIEditAllRoles, 'rolesIMayEditArr' => $rolesIMayEditArr] = fetchMyEditableRoles($loggedInUserBadgeId);
        if ($mayIEditAllRoles) {
            $query["permroles"] = "SELECT PR.permrolename, PR.permroleid, 1 AS mayedit FROM PermissionRoles PR ORDER BY PR.display_order;";
            $resultXML = mysql_query_XML($query);
        } else { // has permission to edit only specific perm roles
            $query["permroles"] = <<<EOD
WITH EL AS (
    SELECT
             PA.elementid
        FROM PermissionAtoms PA
        WHERE
                PA.permatomtag = 'EditUserPermRoles'
            AND PA.elementid IS NOT NULL
            AND EXISTS (
                    SELECT *
                        FROM
                                 UserHasPermissionRole UHPR
                            JOIN Permissions P USING (permroleid)
                            JOIN PermissionAtoms PA2 USING (permatomid)
                        WHERE
                                PA.permatomid = PA2.permatomid
                            AND UHPR.badgeid = ?
                    )
    )
SELECT
              PR.permrolename, PR.permroleid, IF(ISNULL(EL.elementid), 0, 1) AS mayedit
         FROM PermissionRoles PR
    LEFT JOIN EL ON PR.permroleid = EL.elementid
    ORDER BY
        mayedit DESC, PR.display_order;
EOD;
            $resultXML = mysql_prepare_query_XML(
                $query,
                array("permroles" => "s"),
                array("permroles" => array($loggedInUserBadgeId)));
        }
    } else { // has no permission to edit user perm roles
        $query["permroles"] = <<<EOD
SELECT PR.permrolename, PR.permroleid, 0 AS mayedit
    FROM PermissionRoles PR
    ORDER BY PR.display_order;
EOD;
        $resultXML = mysql_query_XML($query);

    }
    if (!$resultXML) {
        RenderErrorAjax($message_error);
        exit();
    }
    // $foo = mb_ereg_replace("<(row|query)([^>]*)/[ ]*>", "<\\1\\2></\\1>", $resultXML->saveXML(), "i"); //for debugging only
    RenderXSLT('FetchUserPermRoles.xsl', array(), $resultXML);
}

// Start here.  Should be AJAX requests only
global $returnAjaxErrors, $return500errors;
$returnAjaxErrors = true;
$return500errors = true;

if (!isLoggedIn() || !may_I('ConTrollImportUsers')) {
    $message_error = "You are not logged in or your session has expired.";
    RenderErrorAjax($message_error);
    exit();

}
$ajax_request_action = getString("ajax_request_action");
if (is_null($ajax_request_action)) {
    $message_error = "Internal error.";
    RenderErrorAjax($message_error);
    exit();
}
//error_log("Reached SubmitAdminParticpants. ajax_request_action: $ajax_request_action");
switch ($ajax_request_action) {
    case "perform_search":
        perform_search();
        break;
    case "import_users":
        import_users();
        break;
    case "fetch_user_perm_roles":
        fetch_user_perm_roles();
        break;
    default:
        $message_error = "Internal error.";
        RenderErrorAjax($message_error);
        exit();
}

?>
