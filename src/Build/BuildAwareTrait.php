<?php

namespace Pantheon\TerminusNodeLogs\Build;

use League\Container\ContainerAwareTrait;
use Pantheon\TerminusNodeLogs\Collections\Builds;

/**
 * Class BuildAwareTrait.
 *
 * Implements the BuildAwareInterface for dependency injection of the Builds collection.
 *
 * @package Pantheon\TerminusNodeLogs\Build
 */
trait BuildAwareTrait
{

    use ContainerAwareTrait;

    /**
     * @var Builds
     */
    protected $builds;

    /***
     * @param Builds $builds
     * @return void
     */
    public function setBuilds(Builds $builds)
    {
        $this->builds = $builds;
    }

    /**
     * @return Builds
     *   The builds' collection for the authenticated user.
     */
    public function builds(): Builds
    {
        if (!$this->builds) {
            $container = $this->getContainer();
            $container->share('builds', Builds::class);
            $container->inflector(BuildAwareInterface::class)
                ->invokeMethod('setBuilds', ['builds']);
            $this->builds = $container->get("builds");
        }

        return $this->builds;
    }
}
