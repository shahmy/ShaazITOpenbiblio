<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('biblio', function (Blueprint $table) {
            $table->increments('bibid');
            $table->dateTime('create_dt');
            $table->dateTime('last_change_dt');
            $table->integer('last_change_userid');
            $table->smallInteger('material_cd');
            $table->smallInteger('collection_cd');
            $table->string('call_nmbr1', 20)->nullable();
            $table->string('call_nmbr2', 20)->nullable();
            $table->string('call_nmbr3', 20)->nullable();
            $table->text('title')->nullable();
            $table->text('title_remainder')->nullable();
            $table->text('responsibility_stmt')->nullable();
            $table->text('author')->nullable();
            $table->text('topic1')->nullable();
            $table->text('topic2')->nullable();
            $table->text('topic3')->nullable();
            $table->text('topic4')->nullable();
            $table->text('topic5')->nullable();
            $table->char('opac_flg', 1);
            $table->engine = 'MyISAM';
        });

        Schema::create('biblio_copy', function (Blueprint $table) {
            $table->integer('bibid');
            $table->integer('copyid')->autoIncrement();
            $table->dateTime('create_dt');
            $table->string('copy_desc', 160)->nullable();
            $table->string('barcode_nmbr', 20);
            $table->char('status_cd', 3);
            $table->dateTime('status_begin_dt');
            $table->date('due_back_dt')->nullable();
            $table->integer('mbrid')->nullable();
            $table->tinyInteger('renewal_count')->unsigned();
            $table->index('barcode_nmbr', 'barcode_index');
            $table->index('mbrid', 'mbr_index');
            $table->primary(['bibid', 'copyid']);
            $table->engine = 'MyISAM';
        });

        Schema::create('biblio_copy_fields', function (Blueprint $table) {
            $table->integer('bibid');
            $table->integer('copyid');
            $table->string('code', 16);
            $table->text('data');
            $table->primary(['bibid', 'copyid', 'code']);
            $table->index('code', 'code_index');
            $table->engine = 'MyISAM';
        });

        Schema::create('biblio_copy_fields_dm', function (Blueprint $table) {
            $table->string('code', 16);
            $table->char('description', 32);
            $table->char('default_flg', 1);
            $table->primary('code');
            $table->engine = 'MyISAM';
        });

        Schema::create('biblio_field', function (Blueprint $table) {
            $table->integer('bibid');
            $table->integer('fieldid')->autoIncrement();
            $table->smallInteger('tag');
            $table->char('ind1_cd', 1)->nullable();
            $table->char('ind2_cd', 1)->nullable();
            $table->char('subfield_cd', 1);
            $table->text('field_data')->nullable();
            $table->primary(['bibid', 'fieldid']);
            $table->engine = 'MyISAM';
        });

        Schema::create('biblio_hold', function (Blueprint $table) {
            $table->integer('bibid');
            $table->integer('copyid');
            $table->integer('holdid')->autoIncrement();
            $table->dateTime('hold_begin_dt');
            $table->integer('mbrid');
            $table->index('mbrid', 'mbr_index');
            $table->primary(['bibid', 'copyid', 'holdid']);
            $table->engine = 'MyISAM';
        });

        Schema::create('biblio_status_dm', function (Blueprint $table) {
            $table->char('code', 3);
            $table->string('description', 40);
            $table->char('default_flg', 1);
            $table->primary('code');
            $table->engine = 'MyISAM';
        });

        Schema::create('biblio_status_hist', function (Blueprint $table) {
            $table->integer('bibid');
            $table->integer('copyid');
            $table->char('status_cd', 3);
            $table->dateTime('status_begin_dt');
            $table->date('due_back_dt')->nullable();
            $table->integer('mbrid')->nullable();
            $table->tinyInteger('renewal_count')->unsigned();
            $table->index('mbrid', 'mbr_index');
            $table->index(['bibid', 'copyid'], 'copy_index');
            $table->engine = 'MyISAM';
        });

        Schema::create('checkout_privs', function (Blueprint $table) {
            $table->smallInteger('material_cd');
            $table->smallInteger('classification');
            $table->tinyInteger('checkout_limit')->unsigned();
            $table->tinyInteger('renewal_limit')->unsigned();
            $table->primary(['material_cd', 'classification']);
            $table->engine = 'MyISAM';
        });

        Schema::create('collection_dm', function (Blueprint $table) {
            $table->smallIncrements('code');
            $table->string('description', 40);
            $table->char('default_flg', 1);
            $table->smallInteger('days_due_back')->unsigned();
            $table->decimal('daily_late_fee', 4, 2);
            $table->engine = 'MyISAM';
        });

        Schema::create('mail_messages', function (Blueprint $table) {
            $table->increments('id');
            $table->string('mail_message_type', 64);
            $table->string('mail_from_mail', 128)->nullable();
            $table->string('mail_from_name', 128)->nullable();
            $table->string('mail_subject', 64)->nullable();
            $table->mediumText('mail_body_html')->nullable();
            $table->mediumText('mail_body_plain')->nullable();
            $table->integer('mail_html');
            $table->engine = 'MyISAM';
        });

        Schema::create('mail_settings', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('pwd_forgotten_settings');
            $table->integer('pwd_forgotten_code_duration');
            $table->integer('mail_process');
            $table->string('mail_host', 64)->nullable();
            $table->string('mail_user', 64)->nullable();
            $table->string('mail_pwd', 128)->nullable();
            $table->string('mail_smtp_secure', 32)->nullable();
            $table->engine = 'MyISAM';
        });

        Schema::create('material_type_dm', function (Blueprint $table) {
            $table->smallIncrements('code');
            $table->string('description', 40);
            $table->char('default_flg', 1);
            $table->string('image_file', 128)->nullable();
            $table->engine = 'MyISAM';
        });

        Schema::create('material_usmarc_xref', function (Blueprint $table) {
            $table->increments('xref_id');
            $table->integer('materialCd')->default(0);
            $table->char('tag', 3)->default('');
            $table->char('subfieldCd', 1)->default('');
            $table->string('descr', 64)->default('');
            $table->char('required', 1)->default('');
            $table->char('cntrltype', 1)->default('');
            $table->engine = 'MyISAM';
        });

        Schema::create('mbr_classify_dm', function (Blueprint $table) {
            $table->smallIncrements('code');
            $table->string('description', 40);
            $table->char('default_flg', 1);
            $table->decimal('max_fines', 4, 2);
            $table->engine = 'MyISAM';
        });

        Schema::create('member', function (Blueprint $table) {
            $table->increments('mbrid');
            $table->string('barcode_nmbr', 20);
            $table->dateTime('create_dt');
            $table->dateTime('last_change_dt');
            $table->integer('last_change_userid');
            $table->string('last_name', 50);
            $table->string('first_name', 50);
            $table->string('pwd', 255)->nullable();
            $table->dateTime('pwd_timeout');
            $table->string('pwd_forgotten', 255)->nullable();
            $table->dateTime('pwd_forgotten_time')->nullable();
            $table->text('address')->nullable();
            $table->string('home_phone', 15)->nullable();
            $table->string('work_phone', 15)->nullable();
            $table->string('email', 128)->nullable();
            $table->smallInteger('classification');
            $table->date('mbrshipend');
            $table->engine = 'MyISAM';
        });

        Schema::create('member_account', function (Blueprint $table) {
            $table->integer('mbrid');
            $table->integer('transid')->autoIncrement();
            $table->dateTime('create_dt');
            $table->integer('create_userid');
            $table->char('transaction_type_cd', 2);
            $table->decimal('amount', 8, 2);
            $table->string('description', 128)->nullable();
            $table->primary(['mbrid', 'transid']);
            $table->engine = 'MyISAM';
        });

        Schema::create('member_fields', function (Blueprint $table) {
            $table->integer('mbrid');
            $table->string('code', 16);
            $table->text('data');
            $table->primary(['mbrid', 'code']);
            $table->index('code', 'code_index');
            $table->engine = 'MyISAM';
        });

        Schema::create('member_fields_dm', function (Blueprint $table) {
            $table->string('code', 16);
            $table->char('description', 32);
            $table->char('default_flg', 1);
            $table->primary('code');
            $table->engine = 'MyISAM';
        });

        Schema::create('session', function (Blueprint $table) {
            $table->integer('userid');
            $table->dateTime('last_updated_dt');
            $table->integer('token');
            $table->engine = 'MyISAM';
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->string('library_name', 128)->nullable();
            $table->text('library_image_url')->nullable();
            $table->char('use_image_flg', 1);
            $table->string('library_hours', 128)->nullable();
            $table->string('library_phone', 40)->nullable();
            $table->text('library_url')->nullable();
            $table->text('opac_url')->nullable();
            $table->smallInteger('session_timeout');
            $table->tinyInteger('items_per_page');
            $table->string('version', 10);
            $table->smallInteger('themeid');
            $table->smallInteger('purge_history_after_months');
            $table->char('block_checkouts_when_fines_due', 1);
            $table->smallInteger('hold_max_days');
            $table->string('locale', 30);
            $table->string('charset', 20)->nullable();
            $table->string('html_lang_attr', 8)->nullable();
            $table->integer('login_attempts');
            $table->integer('pwd_timeout');
            $table->char('mbraccount_online', 1);
            $table->engine = 'MyISAM';
        });

        Schema::create('staff', function (Blueprint $table) {
            $table->increments('userid');
            $table->dateTime('create_dt');
            $table->dateTime('last_change_dt');
            $table->integer('last_change_userid');
            $table->string('username', 20);
            $table->string('pwd', 255);
            $table->dateTime('pwd_timeout');
            $table->string('pwd_forgotten', 255)->nullable();
            $table->dateTime('pwd_forgotten_time')->nullable();
            $table->string('last_name', 30);
            $table->string('first_name', 30)->nullable();
            $table->string('email', 128)->nullable();
            $table->char('suspended_flg', 1);
            $table->char('admin_flg', 1);
            $table->char('circ_flg', 1);
            $table->char('circ_mbr_flg', 1);
            $table->char('catalog_flg', 1);
            $table->char('reports_flg', 1);
            $table->engine = 'MyISAM';
        });

        Schema::create('theme', function (Blueprint $table) {
            $table->smallIncrements('themeid');
            $table->string('theme_name', 40);
            $table->string('title_bg', 20);
            $table->string('title_font_face', 128);
            $table->tinyInteger('title_font_size');
            $table->char('title_font_bold', 1);
            $table->string('title_font_color', 20);
            $table->string('title_align', 30);
            $table->string('primary_bg', 20);
            $table->string('primary_font_face', 128);
            $table->tinyInteger('primary_font_size');
            $table->string('primary_font_color', 20);
            $table->string('primary_link_color', 20);
            $table->string('primary_error_color', 20);
            $table->string('alt1_bg', 20);
            $table->string('alt1_font_face', 128);
            $table->tinyInteger('alt1_font_size');
            $table->string('alt1_font_color', 20);
            $table->string('alt1_link_color', 20);
            $table->string('alt2_bg', 20);
            $table->string('alt2_font_face', 128);
            $table->tinyInteger('alt2_font_size');
            $table->string('alt2_font_color', 20);
            $table->string('alt2_link_color', 20);
            $table->char('alt2_font_bold', 1);
            $table->string('border_color', 20);
            $table->tinyInteger('border_width');
            $table->tinyInteger('table_padding');
            $table->engine = 'MyISAM';
        });

        Schema::create('transaction_type_dm', function (Blueprint $table) {
            $table->char('code', 2);
            $table->string('description', 40);
            $table->char('default_flg', 1);
            $table->primary('code');
            $table->engine = 'MyISAM';
        });

        Schema::create('usmarc_block_dm', function (Blueprint $table) {
            $table->tinyInteger('block_nmbr');
            $table->string('description', 80);
            $table->primary('block_nmbr');
            $table->engine = 'MyISAM';
        });

        Schema::create('usmarc_indicator_dm', function (Blueprint $table) {
            $table->smallInteger('tag');
            $table->tinyInteger('indicator_nmbr');
            $table->char('indicator_cd', 1);
            $table->string('description', 80);
            $table->primary(['tag', 'indicator_nmbr', 'indicator_cd']);
            $table->engine = 'MyISAM';
        });

        Schema::create('usmarc_subfield_dm', function (Blueprint $table) {
            $table->smallInteger('tag');
            $table->char('subfield_cd', 1);
            $table->string('description', 80);
            $table->char('repeatable_flg', 1);
            $table->primary(['tag', 'subfield_cd']);
            $table->engine = 'MyISAM';
        });

        Schema::create('usmarc_tag_dm', function (Blueprint $table) {
            $table->tinyInteger('block_nmbr');
            $table->smallInteger('tag');
            $table->string('description', 80);
            $table->string('ind1_description', 80);
            $table->string('ind2_description', 80);
            $table->char('repeatable_flg', 1);
            $table->primary(['block_nmbr', 'tag']);
            $table->engine = 'MyISAM';
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('biblio');
        Schema::dropIfExists('biblio_copy');
        Schema::dropIfExists('biblio_copy_fields');
        Schema::dropIfExists('biblio_copy_fields_dm');
        Schema::dropIfExists('biblio_field');
        Schema::dropIfExists('biblio_hold');
        Schema::dropIfExists('biblio_status_dm');
        Schema::dropIfExists('biblio_status_hist');
        Schema::dropIfExists('checkout_privs');
        Schema::dropIfExists('collection_dm');
        Schema::dropIfExists('mail_messages');
        Schema::dropIfExists('mail_settings');
        Schema::dropIfExists('material_type_dm');
        Schema::dropIfExists('material_usmarc_xref');
        Schema::dropIfExists('mbr_classify_dm');
        Schema::dropIfExists('member');
        Schema::dropIfExists('member_account');
        Schema::dropIfExists('member_fields');
        Schema::dropIfExists('member_fields_dm');
        Schema::dropIfExists('session');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('staff');
        Schema::dropIfExists('theme');
        Schema::dropIfExists('transaction_type_dm');
        Schema::dropIfExists('usmarc_block_dm');
        Schema::dropIfExists('usmarc_indicator_dm');
        Schema::dropIfExists('usmarc_subfield_dm');
        Schema::dropIfExists('usmarc_tag_dm');
    }
};
