<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentFeeVouchersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('student_fee_vouchers', function (Blueprint $table) {
            $table->id();
            //$table->integer('student_id');
            $table->integer('fee_id');
           // $table->string('date_month');
            //$table->string('due_date');
            $table->decimal('total', 10,2);
            $table->decimal('discount', 10,2);
            $table->decimal('grand_total', 10,2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('student_fee_vouchers');
    }
}
