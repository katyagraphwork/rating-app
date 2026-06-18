<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBshafferoauthtables extends Migration
{
    public function up()
    {

        $this->db->disableForeignKeyChecks();

        $this->forge->addField([
            'client_id'     => ['type' => 'VARCHAR', 'constraint' => 80],
            'client_secret' => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'redirect_uri'  => ['type' => 'VARCHAR', 'constraint' => 2000, 'null' => true],
            'grant_types'   => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'scope'         => ['type' => 'VARCHAR', 'constraint' => 4000, 'null' => true],
            'user_id'       => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
        ]);
        $this->forge->addPrimaryKey('client_id');
        $this->forge->createTable('oauth_clients', true);

        $this->forge->addField([
            'access_token' => ['type' => 'VARCHAR', 'constraint' => 40],
            'client_id'    => ['type' => 'VARCHAR', 'constraint' => 80],
            'user_id'      => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'expires'      => ['type' => 'TIMESTAMP'],
            'scope'        => ['type' => 'VARCHAR', 'constraint' => 4000, 'null' => true],
        ]);
        $this->forge->addPrimaryKey('access_token');
        $this->forge->createTable('oauth_access_tokens', true);

        $this->forge->addField([
            'refresh_token' => ['type' => 'VARCHAR', 'constraint' => 40],
            'client_id'     => ['type' => 'VARCHAR', 'constraint' => 80],
            'user_id'       => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'expires'       => ['type' => 'TIMESTAMP'],
            'scope'         => ['type' => 'VARCHAR', 'constraint' => 4000, 'null' => true],
        ]);
        $this->forge->addPrimaryKey('refresh_token');
        $this->forge->createTable('oauth_refresh_tokens', true);

        $this->forge->addField([
            'scope'      => ['type' => 'VARCHAR', 'constraint' => 80],
            'is_default' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
        ]);
        $this->forge->addPrimaryKey('scope');
        $this->forge->createTable('oauth_scopes', true);

        $this->forge->addField([
            'client_id'  => ['type' => 'VARCHAR', 'constraint' => 80],
            'subject'    => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'public_key' => ['type' => 'VARCHAR', 'constraint' => 2000],
        ]);
        $this->forge->addPrimaryKey('client_id');
        $this->forge->createTable('oauth_jwt', true);

        $this->db->enableForeignKeyChecks();
    }

    public function down()
    {
        $this->db->disableForeignKeyChecks();
        $this->forge->dropTable('oauth_clients', true);
        $this->forge->dropTable('oauth_access_tokens', true);
        $this->forge->dropTable('oauth_refresh_tokens', true);
        $this->forge->dropTable('oauth_scopes', true);
        $this->forge->dropTable('oauth_jwt', true);
        $this->db->enableForeignKeyChecks();
    }
}