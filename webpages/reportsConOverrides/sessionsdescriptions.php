<?php
// Copyright (c) 2022-2026 Peter Olszowka/Tim Szczesuil All rights reserved. See copyright document for more details.
$report = [];
$report['name'] = 'All Sessions With Description';
$report['description'] = 'Shows all sessions with description.';
$report['categories'] = array(
    'Boskone Central' => 260,
);
$report['columns'] = array(
    array(),
    array(),
    array(),
    array(),
    array()
);
$report['queries'] = [];
$report['queries']['sessions'] =<<<'EOD'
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
$report['xsl'] =<<<'EOD'
<?xml version="1.0" encoding="UTF-8" ?>
<xsl:stylesheet version="1.1" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
    <xsl:output encoding="UTF-8" indent="yes" method="html" />
    <xsl:include href="xsl/reportInclude.xsl" />
    <xsl:template match="/">
        <xsl:choose>
            <xsl:when test="doc/query[@queryName='sessions']/row">
                <table id="reportTable" class="report">
                    <thead>
                        <tr>
                            <th class="report">Session ID</th>
                            <th class="report">Type</th>
                            <th class="report">Title</th>
                            <th class="report">Status</th>
                            <th class="report">Description</th>
                        </tr>
                    </thead>
                    <xsl:apply-templates select="doc/query[@queryName='sessions']/row"/>
                </table>
            </xsl:when>
            <xsl:otherwise>
                <div class="alert alert-danger">No results found.</div>
            </xsl:otherwise>
        </xsl:choose>
    </xsl:template>

    <xsl:template match="doc/query[@queryName='sessions']/row">
        <tr>
            <td class="report">
                <xsl:call-template name="showSessionid">
                    <xsl:with-param name="sessionid" select = "@sessionid" />
                </xsl:call-template>
            </td>
            <td class="report"><xsl:value-of select="@typename" /></td>
            <td class="report">
                <xsl:call-template name="showSessionTitle">
                    <xsl:with-param name="sessionid" select = "@sessionid" />
                    <xsl:with-param name="title" select = "@title" />
                </xsl:call-template>
            </td>
            <td class="report"><xsl:value-of select="@statusname" /></td>
            <td class="report"><xsl:value-of select="@progguiddesc" /></td>
        </tr>
    </xsl:template>
</xsl:stylesheet>
EOD;
