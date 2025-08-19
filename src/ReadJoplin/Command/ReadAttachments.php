<?php

namespace ReadJoplin\Command;

use GuzzleHttp\Client;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use DB;

class ReadAttachments extends AbstractCommand
{
    protected function configure() {
        $this->setName('readattachments')
            ->setDescription('Read Attachments');
    }

    public function execute(InputInterface $input, OutputInterface $output)
    {

        $output->writeln('Read attachments and load these in the database');
        $rows = DB::query("select note_id from tags t
                          ,             notes n
                          where tag='Rekening'
                          and t.note_reference = n.id");
        foreach ($rows as $row) {
            $response = $this->call('notes/'.$row['note_id'].'/resources',['fields' => 'id,filename']);
            foreach ($response['items'] as $item) {
                $output->writeln($row['note_id'].$item['filename']);
                $this->downloadfile('resources/'.$item['id'].'/file', $item['filename']);
            }
        }
        return 1;
    }

}
