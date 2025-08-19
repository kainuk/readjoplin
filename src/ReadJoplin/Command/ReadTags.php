<?php

namespace ReadJoplin\Command;

use GuzzleHttp\Client;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use DB;

class ReadTags extends AbstractCommand
{
    protected function configure() {
        $this->setName('readtags')
            ->setDescription('Read tags');
    }

    public function execute(InputInterface $input, OutputInterface $output)
    {

        $output->writeln('Read tags and load these in the database');
        $rows = DB::query('select id, note_id from notes');
        foreach ($rows as $row) {
            $output->writeln("{$row['note_id']}");
            $response = $this->call('notes/'.$row['note_id'].'/tags');
            foreach ($response['items'] as $tag) {
              DB::insert('tags',[
                'note_reference' => $row['id'],
                'tag' =>$tag['title']
              ]);
            }
        }
        return 1;
    }

}
