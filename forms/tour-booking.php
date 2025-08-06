<?php
  <?php
  /**
  * Requires the "PHP Email Form" library
  * The "PHP Email Form" library is available only in the pro version of the template
  * The library should be uploaded to: vendor/php-email-form/php-email-form.php
  * For more info and help: https://bootstrapmade.com/php-email-form/
  */

  // แก้ไขอีเมลผู้ดูแลระบบที่นี่
  $receiving_email_address = 'contact@example.com';

  if( file_exists($php_email_form = '../assets/vendor/php-email-form/php-email-form.php' )) {
    include($php_email_form);
  } else {
    die('ไม่สามารถโหลดไลบรารี "PHP Email Form" ได้!');
  }

  $register_form = new PHP_Email_Form;
  $register_form->ajax = true;

  $register_form->to = $receiving_email_address;
  $register_form->from_name = $_POST['name'];
  $register_form->from_email = $_POST['email'];
  $register_form->subject = "New cartoon viewer registration request";

  // หากต้องการใช้ SMTP โปรดกรอกข้อมูลให้ถูกต้องด้านล่าง (ไม่บังคับ)
  /*
  $register_form->smtp = array(
    'host' => 'example.com',
    'username' => 'example',
    'password' => 'pass',
    'port' => '587'
  );
  */

  // เพิ่มข้อมูลที่ผู้ใช้กรอกไว้ในอีเมล
  $register_form->add_message($_POST['name'], 'ชื่อผู้ใช้');
  $register_form->add_message($_POST['email'], 'อีเมล');
  $register_form->add_message($_POST['password'], 'รหัสผ่าน (เข้ารหัสก่อนเก็บจริง)', 4);
  $register_form->add_message($_POST['phone'], 'เบอร์โทร');
  $register_form->add_message($_POST['message'], 'ข้อความเพิ่มเติม');

  echo $register_form->send();
?>
