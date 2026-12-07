<?php

namespace Tests\Feature;

use App\Models\Host;
use App\Models\HostLine;
use App\Models\MCompany;
use App\Models\MMaterial;
use App\Models\TTransaction;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TruckScaleWorkflowTest extends TestCase
{
    protected User $superadmin;
    protected User $admin;
    protected User $operator;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createInMemoryTruckScaleSchema();

        $this->superadmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin',
            'user_level' => 1,
            'password' => Hash::make('secret123'),
        ]);

        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin',
            'user_level' => 2,
            'password' => Hash::make('secret123'),
        ]);

        $this->operator = User::create([
            'name' => 'Operator User',
            'email' => 'operator',
            'user_level' => 3,
            'password' => Hash::make('secret123'),
        ]);
    }

    protected function createInMemoryTruckScaleSchema(): void
    {
        if (config('database.default') !== 'sqlite') {
            $this->fail('Refusing to run test schema creation outside sqlite :memory:. Current connection: ' . config('database.default'));
        }

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->tinyInteger('user_level');
            $table->string('email')->unique();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('m_company', function (Blueprint $table) {
            $table->increments('id');
            $table->string('CompanyID');
            $table->string('CompanyName');
            $table->text('CompanyAddress')->nullable();
            $table->string('CompanyCity')->nullable();
            $table->string('CompanyCountry')->nullable();
            $table->string('CompanyInitial')->nullable();
            $table->text('Remark')->nullable();
            $table->dateTime('dtRecord')->nullable();
            $table->string('UserRecord')->nullable();
            $table->dateTime('dtModified')->nullable();
            $table->string('UserModified')->nullable();
        });

        Schema::create('m_material', function (Blueprint $table) {
            $table->increments('id');
            $table->string('MaterialID');
            $table->text('MaterialName');
            $table->string('Type')->nullable();
            $table->string('Category')->nullable();
            $table->text('Remark')->nullable();
            $table->dateTime('dtRecord')->nullable();
            $table->string('UserRecord')->nullable();
            $table->dateTime('dtModified')->nullable();
            $table->string('UserModified')->nullable();
        });

        Schema::create('t_transaction', function (Blueprint $table) {
            $table->increments('id');
            $table->string('TransactionID');
            $table->dateTime('TransactionDate');
            $table->dateTime('TransactionDateOut')->nullable();
            $table->tinyInteger('Void')->default(0);
            $table->string('Status')->nullable();
            $table->integer('printCount')->default(0);
            $table->string('TruckNo')->nullable();
            $table->string('CompanyID')->nullable();
            $table->string('MaterialID')->nullable();
            $table->string('DriverName')->nullable();
            $table->text('EditReason')->nullable();
            $table->string('EditReasonType', 50)->nullable();
            $table->text('Remark1')->nullable();
            $table->text('Remark2')->nullable();
            $table->decimal('Gross', 10, 2)->default(0);
            $table->decimal('Tare', 10, 2)->default(0);
            $table->decimal('Nett', 10, 2)->default(0);
            $table->dateTime('dtRecord')->nullable();
            $table->string('UserRecord')->nullable();
            $table->dateTime('dtModified')->nullable();
            $table->string('UserModified')->nullable();
        });

        Schema::create('t_transactionhistory', function (Blueprint $table) {
            $table->increments('id');
            $table->string('TransactionID');
            $table->integer('Sequence');
            $table->decimal('Gross', 10, 2);
            $table->decimal('Tare', 10, 2)->nullable();
            $table->decimal('Nett', 10, 2)->nullable();
            $table->text('EditReason')->nullable();
            $table->string('EditReasonType', 50)->nullable();
            $table->dateTime('dtModified')->nullable();
            $table->string('UserModified')->nullable();
        });

        Schema::create('t_transaction_data_history', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('index')->nullable();
            $table->unsignedInteger('history_id')->nullable();
            $table->integer('id_index')->nullable();
            $table->string('TransactionID')->nullable();
            $table->dateTime('TransactionDate')->nullable();
            $table->dateTime('TransactionDateOut')->nullable();
            $table->tinyInteger('Void')->nullable();
            $table->string('Status')->nullable();
            $table->string('TruckNo')->nullable();
            $table->string('CompanyID')->nullable();
            $table->string('MaterialID')->nullable();
            $table->string('DriverName')->nullable();
            $table->text('EditReason')->nullable();
            $table->string('EditReasonType', 50)->nullable();
            $table->text('Remark1')->nullable();
            $table->text('Remark2')->nullable();
            $table->decimal('Gross', 10, 2)->default(0);
            $table->decimal('Tare', 10, 2)->default(0);
            $table->decimal('Nett', 10, 2)->default(0);
            $table->dateTime('dtRecord')->nullable();
            $table->string('UserRecord')->nullable();
            $table->dateTime('dtModified')->nullable();
            $table->string('UserModified')->nullable();
            $table->integer('user_id')->nullable();
            $table->timestamps();
        });

        Schema::create('hosts', function (Blueprint $table) {
            $table->increments('id');
            $table->string('host_name')->nullable();
            $table->string('host_ip')->nullable();
            $table->integer('host_port_plc')->nullable();
            $table->dateTime('createdAt')->nullable();
            $table->dateTime('updatedAt')->nullable();
        });

        Schema::create('hostlines', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('host_id');
            $table->string('host_line')->nullable();
            $table->string('read_start_addr')->nullable();
            $table->integer('read_count_addr')->nullable();
            $table->string('read_realtime_addr')->nullable();
            $table->integer('read_realtime_count_addr')->nullable();
            $table->string('write_flag_addr')->nullable();
            $table->string('write_flag')->nullable();
            $table->string('read_value')->nullable();
            $table->integer('active')->nullable();
            $table->dateTime('createdAt')->nullable();
            $table->dateTime('updatedAt')->nullable();
        });

        Schema::create('logs', function (Blueprint $table) {
            $table->increments('id');
            $table->string('log_type')->nullable();
            $table->text('logs');
            $table->string('user_id')->nullable();
            $table->timestamps();
        });
    }

    public function test_login_redirects_by_user_level(): void
    {
        $this->post('/login', ['email' => 'operator', 'password' => 'secret123'])
            ->assertRedirect('/weighing');

        $this->post('/logout');

        $this->post('/login', ['email' => 'admin', 'password' => 'secret123'])
            ->assertRedirect('/');
    }

    public function test_role_access_permissions_are_enforced(): void
    {
        // Operator cannot access master, report, user, or host
        $this->actingAs($this->operator);
        $this->get('/weighing')->assertOk();
        $this->get('/company')->assertForbidden();
        $this->get('/material')->assertForbidden();
        $this->get('/report-daily')->assertForbidden();
        $this->get('/user')->assertForbidden();
        $this->get('/host')->assertForbidden();

        // Admin can access master & report, but not user or host
        $this->actingAs($this->admin);
        $this->get('/company')->assertOk();
        $this->get('/material')->assertOk();
        $this->get('/report-daily')->assertOk();
        $this->get('/user')->assertForbidden();
        $this->get('/host')->assertForbidden();

        // Superadmin can access user & host
        $this->actingAs($this->superadmin);
        $this->get('/user')->assertOk();
        $this->get('/host')->assertOk();
    }

    public function test_master_company_and_material_auto_generate_codes(): void
    {
        $this->actingAs($this->admin);

        $this->post('/company/store', [
            'CompanyName' => 'PT. Central Motor Wheel Indonesia',
            'CompanyCity' => 'Pasuruan',
        ])->assertRedirect(route('company'));

        $company = MCompany::first();
        $this->assertNotNull($company);
        $this->assertSame('C-0001', $company->CompanyID);

        $this->post('/material/store', [
            'MaterialName' => 'SCRAP Aluminium',
            'Type' => 'Alloy',
        ])->assertRedirect(route('material'));

        $material = MMaterial::first();
        $this->assertNotNull($material);
        $this->assertSame('M-0001', $material->MaterialID);
    }

    public function test_full_weighing_lifecycle_in_out_edit_cancel_void_and_print(): void
    {
        $this->actingAs($this->admin);

        $company = MCompany::create(['CompanyID' => 'C-0001', 'CompanyName' => 'PT CMWI']);
        $material = MMaterial::create(['MaterialID' => 'M-0001', 'MaterialName' => 'SCRAP Aluminium']);

        // 1. Open Weighing 1 screen -> auto-creates blank draft transaction
        $this->get('/weighing')->assertOk();
        $draft = TTransaction::first();
        $this->assertNotNull($draft);
        $this->assertNull($draft->Status);

        // 2. Store Timbang 1 -> Status becomes 'open' and creates next blank draft
        $this->postJson('/weighing/store', [
            'TransactionID' => $draft->TransactionID,
            'TruckNo' => 'N-1234-AB',
            'CompanyID' => $company->CompanyID,
            'MaterialID' => $material->MaterialID,
            'DriverName' => 'Budi',
            'Gross' => 15000,
        ])->assertOk()->assertJsonPath('status', 'success');

        $draft->refresh();
        $this->assertSame('open', $draft->Status);
        $this->assertSame(15000.0, (float) $draft->Gross);

        // 3. Store Timbang 2 -> Status becomes 'close'
        $this->postJson('/weighing/store', [
            'TransactionID' => $draft->TransactionID,
            'TruckNo' => 'N-1234-AB',
            'CompanyID' => $company->CompanyID,
            'MaterialID' => $material->MaterialID,
            'DriverName' => 'Budi',
            'Gross' => 15000,
            'Tare' => 5000,
            'Nett' => 10000,
        ])->assertOk()->assertJsonPath('status', 'success');

        $draft->refresh();
        $this->assertSame('close', $draft->Status);
        $this->assertSame(10000.0, (float) $draft->Nett);

        // 4. Print receipt (1st print & 2nd reprint creates history)
        $this->postJson('/print', ['id' => $draft->TransactionID, 'ret' => 'json'])
            ->assertOk()
            ->assertJsonPath('status', 'success');
        $this->postJson('/print', ['id' => $draft->TransactionID, 'ret' => 'json', 'EditReason' => 'Printer macet'])
            ->assertOk();

        $draft->refresh();
        $this->assertSame(2, $draft->printCount);
        $this->assertDatabaseCount('t_transactionhistory', 1);
        $this->assertDatabaseCount('t_transaction_data_history', 1);

        // 5. Koreksi Data
        $this->postJson('/weighing/edit-store', [
            'button' => 'weighing2',
            'TransactionID' => $draft->TransactionID,
            'TruckNo' => 'N-1234-AB',
            'CompanyID' => $company->CompanyID,
            'MaterialID' => $material->MaterialID,
            'DriverName' => 'Budi',
            'Gross' => 15000,
            'Tare' => 4500,
            'Nett' => 10500,
            'EditReason' => 'Koreksi tare',
        ])->assertOk()->assertJsonPath('status', 'success');

        $draft->refresh();
        $this->assertSame(10500.0, (float) $draft->Nett);

        // 6. Batal Timbang 2 -> Status reverts to 'open'
        $this->postJson('/weighing/edit-cancel-weighing-2', [
            'TransactionID' => $draft->TransactionID,
            'EditReason' => 'Batal timbang 2',
            'Gross' => 15000,
        ])->assertOk()->assertJsonPath('status', 'success');

        $draft->refresh();
        $this->assertSame('open', $draft->Status);
        $this->assertSame(0.0, (float) $draft->Tare);

        // 7. Void transaction
        $this->postJson('/weighing/destroy', [
            'TransactionID' => $draft->TransactionID,
            'EditReason' => 'Batal kirim',
        ])->assertOk()->assertJsonPath('status', 'success');

        $draft->refresh();
        $this->assertSame(1, $draft->Void);
    }

    public function test_legacy_plc_polling_endpoint_returns_hostline(): void
    {
        $this->actingAs($this->operator);

        Host::create(['id' => 1, 'host_name' => 'PLC', 'host_ip' => '192.168.113.9', 'host_port_plc' => 9600]);
        HostLine::create([
            'id' => 1,
            'host_id' => 1,
            'host_line' => 'Timbangan Truck Scale',
            'read_value' => 'ST,GS,+02101.4kg',
            'active' => 1,
        ]);

        $this->postJson('/weighing/get-weight', ['hostID' => 1, 'hostLineID' => 1])
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('hostLineActive', 1)
            ->assertJsonPath('data.read_value', 'ST,GS,+02101.4kg');
    }
}
