<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePackagesTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => false],
            'slug'        => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => false],
            'category'    => ['type' => 'ENUM', 'constraint' => ['adventure', 'cultural', 'beach', 'nature', 'family'], 'default' => 'cultural'],
            'duration'    => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => false],
            'price'       => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => '700000.00'],
            'price_note'  => ['type' => 'VARCHAR', 'constraint' => 100, 'default' => 'per trip (max 4 orang)'],
            'description' => ['type' => 'TEXT', 'null' => false],
            'inclusions'  => ['type' => 'TEXT', 'null' => true],
            'exclusions'  => ['type' => 'TEXT', 'null' => true],
            'itinerary'   => ['type' => 'TEXT', 'null' => true],
            'image_main'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'image_2'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'image_3'       => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'image_4'       => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'image_5'       => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'image_6'       => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'image_7'       => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'is_featured' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_active'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'sort_order'  => ['type' => 'SMALLINT', 'default' => 0],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey('is_active');
        $this->forge->addKey('is_featured');
        $this->forge->createTable('packages');
    }

    public function down(): void
    {
        $this->forge->dropTable('packages');
    }
}
