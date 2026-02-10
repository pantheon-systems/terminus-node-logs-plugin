<?php

namespace Pantheon\TerminusNodeLogs\Commands;

use Pantheon\Terminus\Commands\StructuredListTrait;
use Pantheon\TerminusNodeLogs\Build\BuildAwareTrait;

/**
 * Fetch the list of builds for a site.
 */
class NodeLogsBuildListCommand extends NodeLogsBaseCommand
{

    use BuildAwareTrait;
    use StructuredListTrait;

    /**
     * Print the list of builds to the log.
     *
     * @authorize
     * @filter-output
     *
     * @command node:logs:build:list
     * @alias nlbl
     *
     * @field-labels
     *   id: ID
     *   status: Status
     *   branch: Branch/Tag
     *   commit: Commit
     *   created: Created
     *   completed: Completed
     *
     * @return \Consolidation\OutputFormatters\StructuredData\RowsOfFields
     *
     * @param string $site_env Site & environment in the format `site-name.env` (only Test or Live environment)
     * @option string $status Filter by build status. Valid values: SUCCESS, FAILURE, WORKING, TIMEOUT.
     * @option string $branch Filter by branch or tag name.
     * @option string $limit Limit the number of builds returned.
     */
    public function buildList($site_env, $options = [
        "status" => null,
        "limit" => 10,
        "branch" => null,
    ])
    {
        $this->requireSiteIsNotFrozen($site_env);

        $site = $this->getSiteById($site_env);
        $env = explode('.', $site_env)[1];

        if ($env == "") {
            $this->log()->error('Please provide a valid environment to list the builds.');
            return;
        }

        $builds = $this->getFromUrl(
            sprintf('/api/sites/%s/environment/%s/build/list?%s', $site->id, $env, http_build_query([
                    'status' => $options['status'],
                    'limit'=> $options['limit'],
                    'branch' => $options['branch'],
            ]))
        );

        if (empty($builds)) {
            $this->log()->notice(sprintf('No builds found for the "%s" environment.', $env));
            return;
        }

        $this->builds()->fetch($builds);
        return $this->getRowsOfFields($this->builds);
    }
}
