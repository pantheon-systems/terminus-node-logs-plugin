<?php

namespace Pantheon\TerminusNodeLogs\Commands;

use Pantheon\TerminusNodeLogs\Build\BuildAwareTrait;

/**
 * Fetch the run time logs for a site.
 */
class NodeLogsRuntimeGetCommand extends NodeLogsBaseCommand
{

    /**
     * Print the run time log for last 24 hours.
     *
     * @authorize
     *
     * @command node:logs:runtime:get
     * @alias nlrg, node:logs:runtime
     *
     * @param string $site_env Site & environment in the format `site-name.env` (only Test or Live environment)
     * @option string log-name Filter by log name. Valid values: requests, stdout, stderr, system.
     * @option string severity Filter by log severity. Valid values: default, debug, info, notice, warning, error, critical, alert, emergency.
     */
    public function runtimeGet($site_env, $options = [
        'log-name' => '',
        'severity' => '',
    ])
    {
        $this->requireSiteIsNotFrozen($site_env);

        $site = $this->getSiteById($site_env);
        $env = explode('.', $site_env)[1];

        $url = sprintf('/api/sites/%s/environment/%s/run/log', $site->id, $env);

        $query = [];
        if (!empty($options['log-name'])) {
            $query['logName'] = ($options['log-name'] == "system") ? "varlog/system" : $options['log-name'];
        }

        if (!empty($options['severity'])) {
            $query['severity'] = $options['severity'];
        }

        if (!empty($query)) {
            $url .= '?' . http_build_query($query);
        }

        $logs = $this->getFromUrl($url);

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
