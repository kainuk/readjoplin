<?php
/*
 * Copyright (c) - 2024 - Klaas Eikelboom - klaas@kainuk.it
 */
namespace ReadJoplin;

use ReadJoplin\Command\ReadAttachments;
use ReadJoplin\Command\ReadNotes;
use ReadJoplin\Command\ReadTags;
use Symfony\Component\Console\Application as SymfonyApplication;
use Symfony\Component\Dotenv\Dotenv;

class ReadJobApplication extends SymfonyApplication{

  /**
   * @param $temboDir
   */
  public function __construct($dir) {
    parent::__construct('ReadJoplin - Read the local Joplin Instance using rest, and do stuff', 'v1.0');
      (new Dotenv())->load($dir.'/.env');
      $this->add(new ReadNotes());
      $this->add(new ReadTags());
      $this->add(new ReadAttachments());
  }


}
