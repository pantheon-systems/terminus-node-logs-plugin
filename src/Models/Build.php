<?php

namespace Pantheon\TerminusSiteLogs\Models;

use Pantheon\Terminus\Models\TerminusModel;

/**
 * Class Build
 *
 * @package Pantheon\TerminusSiteLogs\Models
 */
class Build extends TerminusModel
{

  public const PRETTY_NAME = 'build';

    /**
     * Construct an immutable build.
     */
    public function __construct($build = null, array $options = [])
    {
      parent::__construct(null, $options);
      $this->id = $build->id;
      $this->attributes = (object)[
        'id' => $build->id,
        'status' => $build->status,
        'branch' => $build->environment->branch,
        'created' => $build->created,
      ];
    }
}
