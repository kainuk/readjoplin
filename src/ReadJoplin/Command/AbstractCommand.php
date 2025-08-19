<?php

namespace ReadJoplin\Command;
use DB;
use GuzzleHttp\Client;

use Symfony\Component\Console\Command\Command;

abstract class AbstractCommand extends Command
{
    protected Client $client;

    public function __construct()
    {
        parent::__construct();
        $this->client = $client = new Client([
            // Base URI is used with relative requests
            'base_uri' => 'http://localhost:41184',
            // You can set any number of default request options.
            'timeout'  => 10.0,
        ]);
        DB::$dsn='sqlite:/home/klaas/customer/readjoplin/db/readjoplin.db';
    }

    protected function token()
    {
        return $_ENV['READJOPLIN_TOKEN'];
    }

    protected function call($action, $params = [])
    {
        $query = array_merge($params, ['token' => $this->token()]);
        $response = $this->client->request('GET', $action, [
            'query' => $query
        ]);
        return json_decode($response->getBody()->getContents(), true);
    }

    protected function downloadfile($action, $fileName)
    {
        $query =['token' => $this->token()];
        $response = $this->client->request('GET', $action, [
            'query' => $query
        ]);
        file_put_contents('/home/klaas/customer/readjoplin/download/'.$fileName, $response->getBody()->getContents());
    }
}
