<?php

namespace Tests\Feature;

use App\Filament\Resources\CompanyResource\Pages\EditCompany;
use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class CompanyMarketingArtTest extends TestCase
{
    use RefreshDatabase;

    public function test_edit_page_downloads_the_original_logo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('company-logos/logo.png', 'logo-original');
        $admin = User::factory()->create();
        foreach (['ViewAny', 'View', 'Update'] as $action) {
            $admin->givePermissionTo(Permission::findOrCreate($action.':Company', 'web'));
        }
        $this->actingAs($admin);

        $company = Company::factory()->create([
            'trade_name' => 'Moovin Treinamento',
            'slug' => 'moovin',
            'logo_path' => 'company-logos/logo.png',
        ]);

        Livewire::test(EditCompany::class, ['record' => $company->slug])
            ->assertActionExists('downloadLogo')
            ->callAction('downloadLogo')
            ->assertFileDownloaded('moovin-treinamento-logo.png', 'logo-original');
    }

    public function test_edit_page_reports_a_missing_logo(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();
        foreach (['ViewAny', 'View', 'Update'] as $action) {
            $admin->givePermissionTo(Permission::findOrCreate($action.':Company', 'web'));
        }
        $this->actingAs($admin);

        $company = Company::factory()->create(['logo_path' => null, 'slug' => 'sem-logo']);

        Livewire::test(EditCompany::class, ['record' => $company->slug])
            ->callAction('downloadLogo')
            ->assertNotified('Logomarca não encontrada');
    }
}
