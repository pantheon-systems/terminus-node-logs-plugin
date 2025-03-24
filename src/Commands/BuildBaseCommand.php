<?php

namespace Pantheon\TerminusSiteLogs\Commands;

use Pantheon\Terminus\Commands\Import\SiteCommand;
use Pantheon\Terminus\Request\RequestAwareInterface;
use Pantheon\Terminus\Request\RequestAwareTrait;
use Pantheon\Terminus\Site\SiteAwareInterface;
use Pantheon\Terminus\Site\SiteAwareTrait;
use Pantheon\TerminusSiteLogs\Build\BuildAwareTrait;

/**
 * Fetch the list of builds for a site.
 */
class BuildBaseCommand extends SiteCommand implements SiteAwareInterface, RequestAwareInterface
{

    use BuildAwareTrait;
    use SiteAwareTrait;
    use RequestAwareTrait;

    /**
     * Get build data from a given url.
     *
     * @param string $url Logs url to get logs from.
     *
     * @return array|string|null
     */
    public function getBuildLogsFromUrl(string $url)
    {
        $protocol = $this->getConfig()->get('protocol');
        $host = $this->getConfig()->get('host');

        $url = sprintf('%s://%s%s', $protocol, $host, $url);

        $options = [
            'headers' => [
                'X-Pantheon-Session' => $this->request->session()->get('session'),
            ],
        ];
        $result = $this->request()->request($url, $options);
        $status_code = $result->getStatusCode();

        if ($status_code != 200) {
            return null;
        }

        $data = $result->getData();
        if (empty($data)) {
            return null;
        }

        return $data;
    }

}
