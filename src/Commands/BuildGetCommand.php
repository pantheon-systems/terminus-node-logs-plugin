<?php

namespace Pantheon\TerminusSiteLogs\Commands;

use Pantheon\TerminusSiteLogs\Build\BuildAwareTrait;

/**
 * Fetch the build log for a site.
 */
class BuildGetCommand extends BuildBaseCommand
{

    use BuildAwareTrait;

    /**
     * Print the build log.
     *
     * @authorize
     * 
     * @command build:get
     * @alias build
     * 
     * @param string $site_env Site & environment in the format `site-name.env` (only Test or Live environment)
     * @param string $build_id Build ID
     */
    public function buildGet($site_env, $build_id)
    {
        $this->requireSiteIsNotFrozen($site_env);

        $site = $this->getSiteById($site_env);

        $this->output()->writeln(
          $this->getBuildLogsFromUrl(
            sprintf('/api/sites/%s/build/%s/log', $site->id, $build_id)
          ),
        );
    }

}
