<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
class CreateAdmin extends Command {
    protected $signature = 'app:create-admin';
    protected $description = 'Cipta akaun admin pertama atau tambahan.';
    public function handle(): int {
        $data = ['name'=>$this->ask('Nama'),'email'=>$this->ask('E-mel'),'password'=>$this->secret('Kata laluan (minimum 12 aksara)')];
        $v = Validator::make($data,['name'=>'required|string|max:100','email'=>'required|email|unique:users,email|max:255','password'=>'required|string|min:12']);
        if ($v->fails()) {$this->error($v->errors()->first()); return self::FAILURE;}
        User::create($v->validated());
        $this->info('Admin berjaya dicipta.');
        return self::SUCCESS;
    }
}
