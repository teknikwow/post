<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCompanyProfile extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'company_name'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'brand_subtitle'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'hero_eyebrow'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'hero_title'          => ['type' => 'VARCHAR', 'constraint' => 120],
            'hero_accent'         => ['type' => 'VARCHAR', 'constraint' => 120],
            'hero_description'    => ['type' => 'TEXT'],
            'about_eyebrow'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'about_title'         => ['type' => 'VARCHAR', 'constraint' => 120],
            'about_accent'        => ['type' => 'VARCHAR', 'constraint' => 120],
            'about_description'   => ['type' => 'TEXT'],
            'contact_eyebrow'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'contact_title'       => ['type' => 'VARCHAR', 'constraint' => 120],
            'contact_accent'      => ['type' => 'VARCHAR', 'constraint' => 120],
            'contact_description' => ['type' => 'TEXT'],
            'phone'               => ['type' => 'VARCHAR', 'constraint' => 40],
            'whatsapp'            => ['type' => 'VARCHAR', 'constraint' => 30],
            'email'               => ['type' => 'VARCHAR', 'constraint' => 150],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('company_profile', true);

        $this->db->table('company_profile')->insert([
            'id'                  => 1,
            'company_name'        => 'Teknik',
            'brand_subtitle'      => 'Solusi Teknologi',
            'hero_eyebrow'        => 'Mitra Instalasi & Teknologi',
            'hero_title'          => 'Teknologi tepat.',
            'hero_accent'         => 'Instalasi rapi.',
            'hero_description'    => 'Dari keamanan hingga energi dan konektivitas, kami membantu bisnis Anda terhubung dan berjalan lebih baik.',
            'about_eyebrow'       => 'Tentang Teknik',
            'about_title'         => 'Kami percaya pada',
            'about_accent'        => 'pengerjaan yang benar.',
            'about_description'   => 'Setiap lokasi dan kebutuhan berbeda. Karena itu kami mulai dengan mendengar, lalu merekomendasikan solusi yang masuk akal untuk kebutuhan Anda.',
            'contact_eyebrow'     => 'Mulai dari sini',
            'contact_title'       => 'Punya rencana untuk',
            'contact_accent'      => 'dipasang?',
            'contact_description' => 'Ceritakan sedikit tentang kebutuhan Anda. Tim kami akan menghubungi untuk membahas langkah selanjutnya.',
            'phone'               => '+62 812-3456-7890',
            'whatsapp'            => '6281234567890',
            'email'               => 'halo@teknik.id',
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('company_profile', true);
    }
}
