<?php

namespace ReadJoplin\Command;

use GuzzleHttp\Client;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use DB;

class ReadNotes extends AbstractCommand
{
    protected function configure() {
        $this->setName('readnotes')
            ->setDescription('Read Notes');
    }

    public function execute(InputInterface $input, OutputInterface $output)
    {

        $output->writeln('Reading all the notes in the database'.$this->token());
        $page = 1;
        DB::query('delete from notes');

        do {
            $payload = $this->call('notes', ['order_by' => 'deleted_time', 'page' => $page++, 'fields' => 'id,deleted_time,title']);
            $items = $payload['items'];
            foreach ($items as $item) {
                $output->writeln($item['title']);
                if($item['deleted_time']===0) {
                    DB::insert('notes', [
                        'title' => $item['title'],
                        'note_id' => $item['id'],
                    ]);
                }
            }
        } while ($payload['has_more']);
        return 1;
    }

}
