#!/usr/local/bin/php -q
<?php
// Copyright (c) 2021-2026 Peter Olszowka. All rights reserved. See copyright document for more details.
//This page is intended to be hit from a cron job only.
//Need to add some code to prevent it from being accessed any other way, but leave it exposed for now for testing.
//File location is one that is not intended to be served.
error_reporting(E_ERROR);
require_once('webpages/db_functions.php'); //reset connection to db and check if logged in
require_once('webpages/email_functions.php'); // also loads the Composer autoloader (Symfony Mailer)
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Exception\RfcComplianceException;
if (prepare_db_and_more() === false) {
	echo "Unable to connect to database.\nNo further execution possible.\n";
	exit(1);
};
$now = new DateTime();
echo "Queue run started at " . $now->format('Y-m-d H:m:i') . "\n";

$mailer = get_mailer();

$sql = "SELECT emailqueueid, emailto, emailfrom, emailcc, emailsubject, body, status, emailtimestamp FROM EmailQueue;";
$result = mysqli_query_exit_on_error($sql);
while($row = mysqli_fetch_assoc($result)) {
    $action = "";
    $queueid = $row["emailqueueid"];
	echo "checking: $queueid\n";
	$qdate = new DateTime($row["emailtimestamp"]);

	if ($qdate->diff($now)->days > 7) {
        echo "Message too old, deleting, queued " . $row["emailtimestamp"] . " which is " . $qdate->diff($now)->days . " days old\n";
        $action = "delete";
    } else {
		echo "Retrying\n";
		$message = (new Email())->subject($row['emailsubject']);
		$message->from($row["emailfrom"]);
		$message->text($row["body"]);
        $emailto = $row["emailto"];
        try {
            $message->addTo($emailto);
            if ($row["emailcc"] != "") {
                $message->addCc($row["emailcc"]);
            }
            try {
                $code = 0;
                $sendMailResult = $mailer->send($message);
            }
            catch (TransportExceptionInterface $e) {
                $msg = $e->getMessage();
                $code = $e->getCode();
                if ($code < 500) {
                    $action = "leave";
                    error_log("Mailer transport exception: $msg; send email failed, leaving in queue.");
                } else {
                    $action = "delete";
                    error_log("Mailer transport exception: $msg; send email failed, deleting from queue.");
                }
            }
        }
        catch (RfcComplianceException $e) {
            error_log("Email address $emailto failed, invalid, dropped from queue.");
            echo "$emailto is invalid\n";
            $action = "delete";
        }
        if ($action == "leave") {
            echo "failed, saved for next retry\n";
        } else {
            $action = "delete";
            echo "Delivered\n";
        }
    }

    if ($action == "delete") {
        $sql = "DELETE FROM EmailQueue WHERE emailqueueid = ?;";
        $param_arr = array($queueid);
        $types = "i";
        $rows = mysql_cmd_with_prepare($sql, $types, $param_arr);
    }
    if ($action == "leave") {
        $sql = "UPDATE EmailQueue set status = ? WHERE emailqueueid = ?;";
        $param_arr = array($code, $queueid);
        $types = "ii";
        $rows = mysql_cmd_with_prepare($sql, $types, $param_arr);
    }
}

mysqli_free_result($result);
$now = new DateTime();
echo "Queue run complete at " . $now->format('Y-m-d H:m:i') . "\n";
exit(0);
?>
