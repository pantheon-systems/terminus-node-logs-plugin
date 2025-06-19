<?php

namespace Pantheon\TerminusNodeLogs\Commands;

use Pantheon\TerminusNodeLogs\Build\BuildAwareTrait;

/**
 * Fetch the run time logs for a site.
 */
class NodeLogsRuntimeGetCommand extends NodeLogsBaseCommand
{

    /**
     * Print the run time log.
     *
     * @authorize
     *
     * @command node:logs:runtime:get
     * @alias nlrg
     *
     * @param string $site_env Site & environment in the format `site-name.env` (only Test or Live environment)
     */
    public function runtimeGet($site_env)
    {
        $this->requireSiteIsNotFrozen($site_env);

        $site = $this->getSiteById($site_env);
        $env = explode('.', $site_env)[1];

        $logs = $this->getFromUrl(
                sprintf('/api/sites/%s/environment/%s/run/log', $site->id, $env)
        );

        if (empty($logs)) {
            $this->output()->writeln(
                sprintf('<error>No run time logs found for %s in the last 24 hours.</error>', $site_env)
            );
            return;
        }

        $logs_str = '';
        foreach ($logs as $log) {
            $date = new \DateTime($log->timestamp);
            $date_time = $date->format('Y-m-d H:i:s');
            switch ($log->logName) {
                case 'requests':
                    $logs_str .= sprintf(
                        "[%s] %s %s %sms\n",
                        $date_time,
                        $log->httpRequest->method,
                        $log->httpRequest->path,
                        $log->httpRequest->latency/1000000
                    );
                    break;
                default:
                    switch (gettype($log->payload)) {
                        case 'object':
                        case 'array':
                            $log->payload = json_encode($log->payload, JSON_PRETTY_PRINT);
                            break;
                    }

                    $logs_str .= sprintf(
                        "[%s] %s\n",
                        $date_time,
                        $log->payload
                    );
            }
        }

        $this->output()->writeln($logs_str);
    }

}
