<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $companies = [
            ['name'=>'ABC Pvt Ltd','email'=>'abc@company.com','website'=>'https://abc.com','status'=>1],
            ['name'=>'XYZ Solutions','email'=>'xyz@company.com','website'=>'https://xyz.com','status'=>1],
            ['name'=>'TechCorp','email'=>'tech@company.com','website'=>'https://techcorp.com','status'=>1],
            ['name'=>'GlobalSoft','email'=>'global@company.com','website'=>'https://globalsoft.com','status'=>1],
            ['name'=>'Innovatech','email'=>'innovate@company.com','website'=>'https://innovatech.com','status'=>1],
        ];

        foreach($companies as $company){
            Company::create($company);
        }
    }
}
