<?php

namespace Tests\Feature;

use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PengaduanLampiranTest extends TestCase
{
    use RefreshDatabase;

    public function test_upload_redirects_to_ticket_and_protects_attachment(): void
    {
        Storage::fake('local');
        $this->actingAs(User::factory()->create());
        $response = $this->post(route('pengaduan.store'), [
            'title' => 'Masalah akses',
            'category' => 'Akses Akun',
            'description' => 'Tidak dapat masuk ke akun.',
            'lampiran' => [UploadedFile::fake()->create('bukti.pdf', 10, 'application/pdf')],
        ]);

        $response->assertRedirect()->assertSessionHasNoErrors();
        $ticket = Pengaduan::sole();
        $detail = route('pengaduan.show', $ticket->ticket_number);
        $response->assertRedirect($detail);
        $this->get($detail)->assertOk();
        $this->get(route('pengaduan.index'))->assertOk();
        $file = $ticket->lampiran()->sole();
        Storage::disk('local')->assertExists($file->path_file);
        $url = route('lampiran.show', $file);
        $this->get($url)->assertOk();
        $this->actingAs(User::factory()->create());
        $this->get($url)->assertForbidden();
        $this->get($detail)->assertNotFound();
    }
}
