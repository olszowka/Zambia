<?php
// Copyright (c) 2026 Peter Olszowka All rights reserved. See copyright document for more details.
$report = [];
$report['name'] = 'All Sessions With Description CSV';
$report['description'] = 'Export CSV of all sessions with description.';
$report['categories'] = array(
    'Boskone Central' => 261,
    );
$report['csv_output'] = true;
$report['queries'] = [];
$report['queries']['master'] = <<<'EOD'
SELECT
        S.sessionid, TY.typename, S.title, SS.statusname, S.progguiddesc
    FROM
             Sessions S
         JOIN Types TY USING (typeid)
         JOIN SessionStatuses SS USING (statusid)
   WHERE
            S.statusid in (1, 2, 3, 6, 7) ## Brainstorm, Vetted, Scheduled, Edit Me, Assigned
    ORDER BY
        S.title;
EOD;
$report['output_filename'] = 'sessions_descriptions.csv';
$report['column_headings'] = 'sessionid,type,title,status,description';
