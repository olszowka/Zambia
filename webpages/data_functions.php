<?php
//  Copyright (c) 2011-2026 Peter Olszowka. All rights reserved. See copyright document for more details.
function convertStartTimeToUnits($startTimeHour, $startTimeMin) {
    $startTimeUnits = $startTimeHour * 2;
    if ($startTimeMin >= 30) {
        $startTimeUnits++;
    }
    return $startTimeUnits;
}

function convertEndTimeToUnits($endTimeHour, $endTimeMin) {
    $endTimeUnits = $endTimeHour * 2;
    if ($endTimeMin > 30) {
        $endTimeUnits += 2;
    } elseif ($endTimeMin > 0) {
        $endTimeUnits++;
    }
    return $endTimeUnits;
}

function convertUnitsToHourMin($timeUnits) {
    $hour = floor($timeUnits/2);
    $min = ($timeUnits%2) * 30;
    return array($hour, $min);
}

function fetchCustomText($tag) {
    global $customTextArray;
    if (!empty($customTextArray[$tag])) {
        return $customTextArray[$tag];
    } else {
        return "";
    }
}

function appendCustomTextArrayToXML($xmlDoc) {
    global $customTextArray;
    $customTextNode = $xmlDoc->createElement("customText");
    $docNode = $xmlDoc->getElementsByTagName("doc")->item(0);
    $customTextNode = $docNode->appendChild($customTextNode);
    foreach ($customTextArray as $tag => $customTextValue) {
        $customTextNode->setAttribute($tag, $customTextValue);
    }
    return $xmlDoc;
}

/**
 * Function conv_min2hrsmin()
 * Input is unchecked form input in minutes
 * Output is string in MySql time format
 */
function conv_min2hrsmin($mininput) {
    $min = filter_var($mininput, FILTER_SANITIZE_NUMBER_INT);
    if (($min < 1) or ($min > 3000)) {
        return "00:00:00";
    }
    $hrs = floor($min / 60);
    $minr = $min % 60;
    return (sprintf("%02d:%02d:00", $hrs, $minr));
}

// Function getInt("name", default)
// gets a parameter from $_GET[] or $_POST[] of name
// and confirms it is an integer.
// Safe from referencing nonexisting array index
function getInt($name, $default = false) {
    if (array_key_exists($name, $_GET)) {
        $int = $_GET[$name];
    } elseif (array_key_exists($name, $_POST)) {
        $int = $_POST[$name];
    } else {
        return $default;
    }
    $t = filter_var($int, FILTER_SANITIZE_NUMBER_INT);
    if (mb_strlen($t) == 0) {
        return $default;
    } else {
        return(intval($t));
    }
}

// Function getIntFromData("name", "data", default)
// gets a parameter from $data[] of name
// and confirms it is an integer.
// Safe from referencing nonexisting array index
function getIntFromData($name, $data, $default = false) {
    if (array_key_exists($name, $data)) {
        $int = $data[$name];
    } else {
        return $default;
    }
    $t = filter_var($int, FILTER_SANITIZE_NUMBER_INT);
    if (empty($t) && $t !== 0) {
        return $default;
    } else {
        return(intval($t));
    }
}

// Function getArrayOfInts("name", default)
// gets a parameter from $_GET[] or $_POST[] of name
// and confirms it is an integer.
// Safe from referencing nonexisting array index
function getArrayOfInts($name, $default = false) {
    if (array_key_exists($name, $_GET)) {
        $intArr = $_GET[$name];
    } elseif (array_key_exists($name, $_POST)) {
        $intArr = $_POST[$name];
    } else {
        return $default;
    }
    $retVal = array();
    if ($intArr === "null") {
        return $retVal;
    }
    if (gettype($intArr) === "string") {
        $intArr = array($intArr);
    }
    forEach ($intArr as $int) {
        if (!empty($t = filter_var($int, FILTER_SANITIZE_NUMBER_INT))) {
            $retVal[] = $t;
        }
    }
    if (count($retVal) == 0) {
        return $default;
    } else {
        return $retVal;
    }
}

// Function getArrayOfIntsFromData("name", data, default)
// gets a parameter from $data[] of name
// and confirms it is an integer.
// Safe from referencing nonexisting array index
function getArrayOfIntsFromData($name, $data, $default = false) {
    if (array_key_exists($name, $data)) {
        $intArr = $data[$name];
    } else {
        return $default;
    }
    $retVal = array();
    if ($intArr === "null") {
        return $retVal;
    }
    if (gettype($intArr) === "string") {
        $intArr = array($intArr);
    }
    forEach ($intArr as $int) {
        if (!empty($t = filter_var($int, FILTER_SANITIZE_NUMBER_INT))) {
            $retVal[] = $t;
        }
    }
    if (count($retVal) == 0) {
        return $default;
    } else {
        return $retVal;
    }
}

// Function getString("name")
// gets a parameter from $_GET[] or $_POST[] of name
// and strips slashes
// Safe from referencing nonexisting array index
function getString($name) {
    if (array_key_exists($name, $_GET)) {
        $string = $_GET[$name];
    } elseif (array_key_exists($name, $_POST)) {
        $string = $_POST[$name];
    } else {
        return NULL;
    }
    return stripslashes($string);
}

// Function getStringFromData("name", $data)
// gets a parameter from $data[] of name
// Safe from referencing nonexisting array index
function getStringFromData($name, $data) {
    if (array_key_exists($name, $data)) {
        return $data[$name];
    } else {
        return NULL;
    }
}

// Function getArrayOfStrings("name")
// gets a parameter from $_GET[] or $_POST[] of name
// in form of array and strips slashes from each element
// Safe from referencing nonexisting array index
function getArrayOfStrings($name) {
    if (array_key_exists($name, $_GET)) {
        $array = $_GET[$name];
    } elseif (array_key_exists($name, $_POST)) {
        $array = $_POST[$name];
    } else {
        return array();
    }
    return array_map(function($str) { return stripslashes($str); }, $array);
}

// Function get_nameemail_from_post($name, $email)
// Reads the data posted by the browser form and populates
// the variables from the arguments.  Also stores them in
// SESSION variables.
//
function get_nameemail_from_post(&$name, &$email) {
    $name = stripslashes($_POST['name']);
    $email = stripslashes($_POST['email']);
    $_SESSION['name'] = $name;
    $_SESSION['email'] = $email;
    return;
}

//
// Function get_participant_availability_from_post()
// Reads the data posted by the browser form and populates
// the $partavail global variable with it.
//
// Notes on variables:
// $_POST["availstarttime_$i"], $_POST["availendtime_$i"] are indexes into Times table, 0 for unset;
//
function get_participant_availability_from_post() {
    $partAvail = array();
    // for numeric fields in ParticipantAvailability--convert to 0 if blank
    $partAvail["maxprog"] = getInt("maxprog", "NULL");
    for ($i = 1; $i <= CON_NUM_DAYS; $i++) {
        $partAvail["maxprogday$i"] = getInt("maxprogday$i", 0);
    }
    for ($i = 1; $i <= AVAILABILITY_ROWS; $i++) {
        $partAvail["availstartday_$i"] = getInt("availstartday_$i", 0);
        $partAvail["availstarttime_$i"] = getInt("availstarttime_$i", 0);
        $partAvail["availendday_$i"] = getInt("availendday_$i", 0);
        $partAvail["availendtime_$i"] = getInt("availendtime_$i", 0);
    }
    $partAvail["preventconflict"] = getString("preventconflict");
    $partAvail["numkidsfasttrack"] = getInt("numkidsfasttrack", "NULL");
    $partAvail["otherconstraints"] = getString("otherconstraints");
    return $partAvail;
}

// Function get_session_from_post()
// Reads the data posted by the browser form and populates
// the $session global variable with it.
//
function get_session_from_post() {
    global $session;
    $session["sessionid"] = getInt('sessionid');
    $session["track"] = getInt('track');
    $session["type"] = getInt('type');
    $session["divisionid"] = getInt('divisionid');
    $session["pubstatusid"] = getInt('pubstatusid');
    $session["languagestatusid"] = getInt('languagestatusid');
    $session["pubno"] = getString('pubno');
    $session["title"] = getString('title');
    $session["secondtitle"] = getString('secondtitle');
    $session["pocketprogtext"] = getString('pocketprogtext');
    if (HTML_SESSION === TRUE) {
        // The formatted description is authoritative; the plain text version is derived from it.
        // (Brainstorm form posts only the plain text description.)
        $html = getString('progguidhtml');
        $session["progguidhtml"] = $html;
        $session["progguiddesc"] = $html !== null ? html_to_text($html) : getString('progguiddesc');
    } else {
        // Only the plain text description is edited. Keep the HTML version in step with it so stale formatted text
        // doesn't resurface (e.g. in the editor, or when importing a previous session) if HTML_SESSION is turned back on.
        $text = getString('progguiddesc');
        $session["progguiddesc"] = $text;
        $session["progguidhtml"] = $text !== null ? text_to_html($text) : null;
    }
    $session["persppartinfo"] = getString('persppartinfo');
    $session["tagdest"] = getArrayOfStrings("tagdest");
    $session["featdest"] = getArrayOfStrings("featdest");
    $session["servdest"] = getArrayOfStrings("servdest");
    $session["duration"] = getString('duration');
    $session["atten"] = getString('atten');
    $session["kids"] = getInt('kids');
    $session["invguest"] = isset($_POST["invguest"]);
    $session["signup"] = isset($_POST["signup"]);
    $session["roomset"] = getInt('roomset');
    $session["notesforpart"] = getString('notesforpart');
    $session["servnotes"] = getString('servnotes');
    $session["status"] = getInt('status');
    $session["notesforprog"] = getString('notesforprog');
    if (MEETING_LINK === TRUE) {
        $session["mlink"] = getString('mlink');
    } else {
        $session["mlink"] = "";
    }
    if (RECORDING_LINK === TRUE) {
        $session["rlink"] = getString('rlink');
    } else {
        $session["rlink"] = "";
    }
    if (CAPTION_LINK === TRUE) {
        $session["clink"] = getString('clink');
    } else {
        $session["clink"] = "";
    }
    if (PANELIST_LINK === TRUE) {
        $session["rlink"] = getString('rlink');
    } else {
        $session["rlink"] = "";
    }
}

// Function set_session_defaults()
// Populates the $session global variable with default data
// for use when creating a new session.  Note that if a field is
// an index into a table of options, the default value of "0" signifies
// that "Select" will be displayed in the gui.
//
function set_session_defaults() {
    global $session;
    //$session["sessionid"] set elsewhere
    $session["track"] = 0; // prompt with "SELECT"
    $session["type"] = get_id_with_lowest_display_order('Types', 'typeid');
    $session["divisionid"] = get_id_with_lowest_display_order('Divisions', 'divisionid');
    $session["pubstatusid"] = 2; // default to "Public"
    $session["languagestatusid"] = 1; // default to "English"
    $session["pubno"] = "";
    $session["title"] = "";
    $session["secondtitle"] = "";
    $session["pocketprogtext"] = "";
    $session["persppartinfo"] = "";
    $session["progguidhtml"] = "";
    $session["progguiddesc"] = "";
    $session["featdest"] = "";
    $session["servdest"] = "";
    $session["tagdest"] = "";
    $session["duration"] = DEFAULT_DURATION; //should be specified corresponding to DURATION_IN_MINUTES preference
    $session["atten"] = "";
    $session["kids"] = get_id_with_lowest_display_order('KidsCategories', 'kidscatid');
    $session["signup"] = false; // leave checkbox blank initially
    $session["roomset"] = get_id_with_lowest_display_order('RoomSets', 'roomsetid');
    $session["notesforpart"] = "";
    $session["servnotes"] = "";
    $session["status"] = 6; // default to "Edit Me"
    $session["notesforprog"] = "";
    $session["invguest"] = false; // leave checkbox blank initially
    $session["mlink"] = "";
    $session["rlink"] = "";
}

// Function set_brainstorm_session_defaults
// Populates the $session global variable with default data
// for use when creating a new session in brainstorm.  Note that if a field is
// an index into a table of options, the default value of "0" signifies
// that "Select" will be displayed in the gui.
//
function set_brainstorm_session_defaults() {
    global $session;
    $session["roomset"] = 1; // Whatever is id 1 should be an acceptible default
    if (!may_I('Staff') || BRAINSTORM_STAFF_STATUS === FALSE) {
        $session["status"] = 1; // brainstorm
    }
}

/**
 * Function parse_mysql_time($time)
 * Takes the string $time in "hhh:mm:ss" and return array of "day" and "hour" and "minute"
 */
function parse_mysql_time($time) {
    $result = array();
    $h = 0 + substr($time, 0, strlen($time) - 6);
    $result['hour'] = fmod($h, 24);
    $result['day'] = intval($h / 24);
    $result['minute'] = intval(substr($time, strlen($time) - 5, 2));
    return ($result);
}

//
// Function parse_mysql_time_hours($time)
// Takes the string $time in "hhh:mm:ss" and return array of "hours", "minutes", and "seconds"
//
function parse_mysql_time_hours($time) {
    $result = array();
    $hours = "";
    $minutes = "";
    $seconds = "";
    sscanf($time, "%d:%d:%d", $hours, $minutes, $seconds);
    $result['hours'] = $hours;
    $result['minutes'] = $minutes;
    $result['seconds'] = $seconds;
    return ($result);
}

//
// Function starttime_to_edit_fields($time)
// Takes a Schedule.starttime string (mysql "hhh:mm:ss", measured from start of con, so hours can exceed 24)
// and returns array(day, ampm, "h:mm") suitable for pre-filling the Maintain Room Schedule edit controls.
// day is 1-based; ampm is 0 (AM) or 1 (PM); the hour in "h:mm" is 1-12 (12-hour clock).
//
function starttime_to_edit_fields($time) {
    $parts = parse_mysql_time_hours($time);
    $totalHours = (int)$parts['hours'];
    $day = intdiv($totalHours, 24) + 1;
    $hour24 = $totalHours % 24;
    $ampm = ($hour24 >= 12) ? 1 : 0;
    $hour12 = $hour24 % 12;
    if ($hour12 == 0) {
        $hour12 = 12;
    }
    $minute = (int)$parts['minutes'];
    return array($day, $ampm, $hour12 . ':' . sprintf('%02d', $minute));
}

//
// Function edit_fields_to_starttime($day, $ampm, $hhmm)
// Inverse of starttime_to_edit_fields(): takes a 1-based day, ampm (0=AM/1=PM), and a "h:mm" (1-12 hour clock)
// string, and returns a Schedule.starttime string ("hhh:mm:00", measured from start of con), or false if $hhmm
// doesn't parse as a time.
//
function edit_fields_to_starttime($day, $ampm, $hhmm) {
    if (sscanf($hhmm, "%d:%d", $hour12, $minute) !== 2 || $hour12 < 1 || $hour12 > 12 || $minute < 0 || $minute > 59) {
        return false;
    }
    $hourValue = $hour12 % 12; // 12 o'clock is represented as 0 within its half of the day
    $totalMinutes = ($day - 1) * 1440 + $ampm * 720 + $hourValue * 60 + $minute;
    $hours = intdiv($totalMinutes, 60);
    $minutes = $totalMinutes % 60;
    return sprintf('%03d:%02d:00', $hours, $minutes);
}

//
// Function format_duration_for_edit($duration)
// Takes a Sessions.duration string (mysql "hh:mm:ss") and formats it for display/editing per the
// DURATION_IN_MINUTES preference: total minutes if TRUE, "h:mm" (hour not zero-padded) if FALSE.
//
function format_duration_for_edit($duration) {
    $parts = parse_mysql_time_hours($duration);
    if (DURATION_IN_MINUTES === TRUE) {
        return strval((int)$parts['hours'] * 60 + (int)$parts['minutes']);
    }
    return $parts['hours'] . ':' . sprintf('%02d', (int)$parts['minutes']);
}

//
// Function parse_duration_for_db($editduration)
// Inverse of format_duration_for_edit(): takes the submitted edit-duration text (format depends on
// DURATION_IN_MINUTES, same convention as the session create/edit "duration" field) and returns a
// Sessions.duration string ("hh:mm:ss") suitable for use in an UPDATE, or false if it doesn't parse.
//
function parse_duration_for_db($editduration) {
    if (DURATION_IN_MINUTES === TRUE) {
        $min = filter_var($editduration, FILTER_SANITIZE_NUMBER_INT);
        if ($min === false || $min === null || $min === '' || $min < 1 || $min > 3000) {
            return false;
        }
        return sprintf('%02d:%02d:00', intdiv((int)$min, 60), $min % 60);
    }
    $editduration = trim((string)$editduration);
    if (str_starts_with($editduration, ':')) {
        $editduration = '0' . $editduration; // treat ":30" as "0:30"
    }
    if (sscanf($editduration, "%d:%d", $hours, $minutes) !== 2 || $hours < 0 || $minutes < 0 || $minutes > 59 || ($hours == 0 && $minutes == 0)) {
        return false;
    }
    return sprintf('%02d:%02d:00', $hours, $minutes);
}

//
// Function duration_to_minutes($duration)
// Takes a Sessions.duration string (mysql "hh:mm:ss") and returns the total number of minutes, for numeric
// comparison purposes (e.g. detecting whether an edited duration actually differs from the stored one).
//
function duration_to_minutes($duration) {
    $parts = parse_mysql_time_hours($duration);
    return (int)$parts['hours'] * 60 + (int)$parts['minutes'];
}

//
// Function time_description($time)
// Takes the string $time and return string describing time
// $time is mysql output measured from start of con
// result is like "Fri 1:00 PM"
//
function time_description($time) {
    global $con_start_php_timestamp;
    $atime = parse_mysql_time($time);
    try {
        $interval = new DateInterval(sprintf("P%dDT%dH%dM", $atime["day"], $atime["hour"], $atime["minute"]));
    } catch (Exception $e) {
        return false;
    }
    $netdatetime = date_add (clone $con_start_php_timestamp , $interval );
    if ($netdatetime === false) {
        return false;
    }
    return date_format($netdatetime, "D g:i A");
}

//
// Function timeDescFromUnits($timeUnits)
// Takes the int $timeUnits which is the number of time units (1/2 hours)
// from the start of the con and converts to string like "Fri 1:00 PM"
function timeDescFromUnits($timeUnits) {
    global $con_start_php_timestamp;
    $days = intval($timeUnits / 48);
    $hours = intval(($timeUnits % 48) / 2);
    $minutes = 30 * $timeUnits % 2;
    try {
        $interval = new DateInterval(sprintf("P%dDT%dH%dM", $days, $hours, $minutes));
    } catch (Exception $e) {
        return false;
    }
    $netdatetime = date_add (clone $con_start_php_timestamp , $interval );
    if ($netdatetime === false) {
        return false;
    }
    return date_format($netdatetime, "D g:i A");
}

//
// Function longDayNameFromInt($daynum)
// Take the int $daynum which represents day of the con (starting at 1)
// and returns the string with the full day of the week, e.g. "Friday", "Saturday"
// for that day taking into account the configured start of the con CON_START_DATIM
function longDayNameFromInt($daynum) {
    global $con_start_php_timestamp;
    if ($daynum == 1) {
        return date_format($con_start_php_timestamp, "l");
    }
    try {
        $interval = new DateInterval(sprintf("P%dD", $daynum - 1));
    } catch (Exception $e) {
        return false;
    }
    $netdatetime = date_add (clone $con_start_php_timestamp , $interval );
    if ($netdatetime === false) {
        return false;
    }
    return date_format($netdatetime, "l");
}

//
// Function fix_slashes($arg)
// Takes the string $arg and removes multiple slashes,
// slash-quote and slash-double quote.
function fix_slashes($arg) {
    while (($pos = strpos($arg, "\\\\")) !== false) {
        if ($pos == 0) {
            $arg = substr($arg, 1);
        } else {
            $arg = substr($arg, 0, $pos) . substr($arg, $pos + 1);
        }
    }
    while (($pos = strpos($arg, "\\'")) !== false) {
        if ($pos == 0) {
            $arg = substr($arg, 1);
        } else {
            $arg = substr($arg, 0, $pos) . substr($arg, $pos + 1);
        }
    }
    while (($pos = strpos($arg, "\\\"")) !== false) {
        if ($pos == 0) {
            $arg = substr($arg, 1);
        } else {
            $arg = substr($arg, 0, $pos) . substr($arg, $pos + 1);
        }
    }
    return $arg;
}

// Function may_I($permatomtag)
// $permatomtag is a string which designates a permission atom
// returns TRUE if user has this permission in the current phase(s)
//
function may_I($permatomtag) {
    if (!isset($_SESSION['permission_set'])) {
        return false;
    }
    if (!is_array($_SESSION['permission_set'])) {
        return false;
    }
    return (in_array($permatomtag, $_SESSION['permission_set']));
}

/**
 * Function GeneratePermissionSetXML()
 * returns an XMLDoc as if from a query with the permission set from the Session.
 */
function GeneratePermissionSetXML() {
    $permissionSetXML = new DomDocument("1.0", "UTF-8");
    $doc = $permissionSetXML -> createElement("doc");
    $doc = $permissionSetXML -> appendChild($doc);
    $queryNode = $permissionSetXML -> createElement("query");
    $queryNode = $doc -> appendChild($queryNode);
    $queryNode->setAttribute("queryname", "permission_set");
    foreach($_SESSION['permission_set'] as $permAtomTag) {
        $rowNode = $permissionSetXML->createElement("row");
        $rowNode = $queryNode->appendChild($rowNode);
        $rowNode->setAttribute("permatomtag", $permAtomTag);
    }
    // echo(mb_ereg_replace("<(query|row)([^>]*/[ ]*)>", "<\\1\\2></\\1>", $permissionSetXML->saveXML(), "i"));
    return $permissionSetXML;
}

// Function generateControlString()
// $paramArray is an associative array of info to be hidden in a form
// $controliv is optional initialization vector; it will be created for you if not specified
// returns an associate array of:
// "control" => encrypted representation of $paramArray
// "controliv" => initialization vector
// the set of which can be reconstructed by interpretControlString()
function generateControlString($paramArray, $controliv = '') {
    if ($controliv == '') {
        $ivlen = openssl_cipher_iv_length('aes-128-cbc');
        $controliv = openssl_random_pseudo_bytes($ivlen);
    }
    $control = openssl_encrypt(json_encode($paramArray), 'aes-128-cbc', ENCRYPT_KEY, 0, $controliv);
    return array("controliv" => base64_encode($controliv), "control" => $control);
}

/**
 * Function interpretControlString()
 * $control and $controliv were returned from generateControlString() and passed through a form.
 * returns the original associative array sent to generateControlString()
 */
function interpretControlString($control, $controliv) {
    return json_decode(openssl_decrypt($control, 'aes-128-cbc', ENCRYPT_KEY, 0, base64_decode($controliv)), true);
}

/**
 * Function var_error_log()
 * $object = object to be dumped to the PHP error log
 * the object is walked and written to the PHP error log using var_dump and a redirect of the output buffer.
 */
function var_error_log( $object=null ){
    ob_start();                    // start buffer capture
    var_dump( $object );           // dump the values
    $contents = ob_get_contents(); // put the buffer into a variable
    ob_end_clean();                // end capture
    error_log( $contents );        // log contents of the result of var_dump( $object )
}

// Function ArrayToXML()
// $queryname = name attribute of the query node
// $array = array to write to that doc element as rows
// $xml = existing XML structure, if omitted a new XML DOMDocument is created
// returns an XML DOMDocument as if from a query with the contents of the array added
//
function ArrayToXML($queryname, $array, $xml = null) {
    // Create the XML object if needed, else use the existing doc
    if (is_null($xml)) {
        $xml = new DomDocument("1.0", "UTF-8");
        $doc = $xml -> createElement("doc");
        $doc = $xml -> appendChild($doc);
        $dosearch = false;
    } else {
        $doc = $xml -> getElementsByTagName("doc")[0];
        $dosearch = true;
    }
    // see if there already is a query node with the name queryname
    $queryNode = null;
    if ($dosearch) {
        $xpath = new DOMXPath($xml);
        $query = "/doc/query[@queryName='options']";
        $elements = $xpath->query($query);

        if (!is_null($elements)) {
            foreach ($elements as $element) {
                if ($element->getAttribute("queryName") == $queryname) {
                    $queryNode = $element;
                    break;
                }
            }
        }
    }

    // if not found, create a new node
    if (is_null($queryNode)) {
        $queryNode = $xml -> createElement("query");
        $queryNode = $doc -> appendChild($queryNode);
        $queryNode->setAttribute("queryName", $queryname);
    }
    // add the elements to the node
    foreach($array as $element) {
        $rowNode = $xml->createElement("row");
        $rowNode = $queryNode->appendChild($rowNode);
        $rowNode->setAttribute("value", $element);
    }
    // echo(mb_ereg_replace("<(query|row)([^>]*/[ ]*)>", "<\\1\\2></\\1>", $permissionSetXML->saveXML(), "i"));
    return $xml;
}

// Function ObjectToXML()
// $queryname = name attribute of the query node
// $object = object to write to that doc element as rows
// $xml = existing XML structure, if omitted a new XML DOMDocument is created
// returns an XML DOMDocument as if from a query with the contents of the object added
//
function ObjecttoXML($queryname, $object, $xml = null) {
    // Create the XML object if needed, else use the existing doc
    if (is_null($xml)) {
        //error_log("object to xml - creating new xml object");
        $xml = new DomDocument("1.0", "UTF-8");
        $doc = $xml -> createElement("doc");
        $doc = $xml -> appendChild($doc);
        $dosearch = false;
    } else {
        //error_log($xml->saveXML());
        $doc = $xml -> getElementsByTagName("doc")[0];
        $dosearch = true;
    }
    // see if there already is a query node with the name queryname
    $queryNode = null;
    if ($dosearch) {
        $xpath = new DOMXPath($xml);
        $query = "/doc/query[@queryName='options']";
        $elements = $xpath->query($query);

        if (!is_null($elements)) {
            foreach ($elements as $element) {
                if ($element->getAttribute("queryName") == $queryname) {
                    $queryNode = $element;
                    break;
                }
            }
        }
    }

    // if not found, create a new node
    if (is_null($queryNode)) {
        $queryNode = $xml -> createElement("query");
        $queryNode = $doc -> appendChild($queryNode);
        $queryNode->setAttribute("queryName", $queryname);
    }
    // add the elements to the node
    foreach($object as $element) {
        $rowNode = $xml->createElement("row");
        $rowNode = $queryNode->appendChild($rowNode);
        foreach($element as $key => $value) {
            $rowNode->setAttribute($key, $value);
        }
    }
    // echo(mb_ereg_replace("<(query|row)([^>]*/[ ]*)>", "<\\1\\2></\\1>", $permissionSetXML->saveXML(), "i"));
    return $xml;
}

// Function html_to_text()
//  $html = html text to convert
//  returns plain text with <p>'s converted to two newlines and <br>'s converted to one newline.
//  remove html codes preserving line break
/**
 * Approximate inverse of html_to_text(): blank lines separate paragraphs, single line breaks become <br>.
 */
function text_to_html($text) {
    $text = trim(str_replace("\r", '', $text));
    if ($text === '') {
        return '';
    }
    $paragraphs = preg_split('/\n\s*\n/', $text);
    $html = '';
    foreach ($paragraphs as $paragraph) {
        $html .= '<p>' . str_replace("\n", "<br>", htmlspecialchars(trim($paragraph), ENT_QUOTES | ENT_HTML5)) . '</p>';
    }
    return $html;
}

function html_to_text($html) {
    $text = preg_replace('=^<p>=i', '', $html);
    $text = preg_replace('=</p>$=i', '', $text);
    $text = str_replace("\r", '', $text);
    $text = str_replace("\n", '', $text);
    $text = preg_replace('=<br */*>=i', "\r\n", $text);
    $text = preg_replace('=</p>=i', "\r\n\r\n", $text);
    $text = preg_replace('=<p[^>]*>=i', '', $text);
    $text = html_entity_decode(strip_tags($text), ENT_QUOTES);
    return $text;
}

/**
 * function if_null_default()
 * if $val is null, return default, else return val
 */
function if_null_default($val, $default) {
    return is_null($val) ? $default : $val;
}

/**
 * function getConStartDate()
 * returns string of convention start date like Friday, January 10, 2020
 */
function getConStartDate() {
    return DateTimeImmutable::createFromFormat('Y-m-d H:i:s', CON_START_DATIM)->format('l, F j, Y');
}

/**
 * function getConEndDate()
 * returns string of convention start date like Friday, January 10, 2020
 */
function getConEndDate() {
    return DateTimeImmutable::createFromFormat('Y-m-d H:i:s', CON_START_DATIM)->
        add(new DateInterval('P'.(CON_NUM_DAYS - 1).'D'))->format('l, F j, Y');
}

/**
 * function participant_display_name_sql()
 * returns SQL expression for name to show in participant dropdowns: pubsname, or firstname lastname if no pubsname
 * expects Participants aliased as P and CongoDump aliased as CD
 */
function participant_display_name_sql() {
    return <<<EOD
CASE
            WHEN IFNULL(P.pubsname, '') != '' THEN P.pubsname
            ELSE CONCAT_WS(' ', NULLIF(CD.firstname, ''), NULLIF(CD.lastname, ''))
            END
EOD;
}

/**
 * function participant_sort_key_sql()
 * returns SQL expression for primary sort key of participant dropdowns:
 * name_for_sorting if populated, else lastname if no pubsname or pubsname contains lastname,
 * else last word of pubsname
 * expects Participants aliased as P and CongoDump aliased as CD
 */
function participant_sort_key_sql() {
    return <<<EOD
CASE
            WHEN IFNULL(P.name_for_sorting, '') != '' THEN P.name_for_sorting
            WHEN IFNULL(P.pubsname, '') = '' OR (IFNULL(CD.lastname, '') != '' AND INSTR(P.pubsname, CD.lastname) > 0) THEN CD.lastname
            ELSE SUBSTRING_INDEX(TRIM(P.pubsname), ' ', -1)
            END
EOD;
}

/**
 * function name_to_tokens($name)
 * returns array of lowercase words in $name with accents removed, apostrophes and similar dropped,
 * and other punctuation (including hyphens) treated as word separators
 */
function name_to_tokens($name) {
    $name = $name ?? '';
    if (class_exists('Normalizer')) {
        $name = preg_replace('/\p{Mn}+/u', '', Normalizer::normalize($name, Normalizer::FORM_D));
    } else {
        $transliterated = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $name);
        if ($transliterated !== false) {
            $name = $transliterated;
        }
    }
    $name = mb_strtolower($name);
    $name = preg_replace('/[\'"`^~\x{2018}\x{2019}]/u', '', $name);
    $name = preg_replace('/[^\p{L}\p{N}]+/u', ' ', $name);
    return preg_split('/ /', trim($name), -1, PREG_SPLIT_NO_EMPTY);
}

/**
 * function participant_dropdown_label($pubsname, $firstname, $lastname, $badgeid)
 * returns label for participant dropdowns: display name - badgeid, with firstname lastname added in parentheses
 * when pubsname is substantially different, i.e. shares no word with lastname (or firstname if no lastname)
 */
function participant_dropdown_label($pubsname, $firstname, $lastname, $badgeid) {
    $pubsname = trim($pubsname ?? '');
    $realName = trim(($firstname ?? '') . ' ' . ($lastname ?? ''));
    if ($pubsname === '') {
        return "$realName - $badgeid";
    }
    $compareTokens = name_to_tokens($lastname);
    if (count($compareTokens) === 0) {
        $compareTokens = name_to_tokens($firstname);
    }
    if (count($compareTokens) === 0 || count(array_intersect($compareTokens, name_to_tokens($pubsname))) > 0) {
        return "$pubsname - $badgeid";
    }
    return "$pubsname ($realName) - $badgeid";
}

?>
