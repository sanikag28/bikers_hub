<?php require_once('header.php');
include('smtp/PHPMailerAutoload.php');
?>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    $banner_forget_password = $row['banner_forget_password'];
}
?>

<?php
if (isset($_POST['form1'])) {

    $valid = 1;


    // $mail = new PHPMailer();
    // $mail->IsSMTP();
    // $mail->SMTPAuth = true;
    // $mail->SMTPSecure = 'tls';
    // $mail->Host = "smtp.gmail.com";
    // $mail->Port = 587;
    // $mail->IsHTML(true);
    // $mail->CharSet = 'UTF-8';
    // //$mail->SMTPDebug = 2; 
    // $mail->Username = "bikershub@gmail.com";
    // $mail->Password = "<password>";
    // $mail->SetFrom("bikershub@gmail.com");
    // $mail->Subject = 'Hello';
    // $mail->Body = 'html_new_tes35335355453t';
    // $mail->AddAddress('bikershub@gmail.com');
    // $mail->SMTPOptions = array('ssl' => array(
    //     'verify_peer' => false,
    //     'verify_peer_name' => false,
    //     'allow_self_signed' => false
    // ));
    // if (!$mail->Send()) {
    //     echo $mail->ErrorInfo;
    // } else {
    //     return 'Sent';
    // }



    if (empty($_POST['cust_email'])) {
        $valid = 0;
        $error_message .= LANG_VALUE_131 . "\\n";
    } else {
        if (filter_var($_POST['cust_email'], FILTER_VALIDATE_EMAIL) === false) {
            $valid = 0;
            $error_message .= LANG_VALUE_134 . "\\n";
        } else {
            $statement = $pdo->prepare("SELECT * FROM tbl_customer WHERE cust_email=?");
            $statement->execute(array($_POST['cust_email']));
            $total = $statement->rowCount();
            if (!$total) {
                $valid = 0;
                $error_message .= LANG_VALUE_135 . "\\n";
            }
        }
    }

    if ($valid == 1) {

        $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
        $statement->execute();
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        foreach ($result as $row) {
            $forget_password_message = $row['forget_password_message'];
        }

        $token = md5(rand());
        $now = time();

        $statement = $pdo->prepare("UPDATE tbl_customer SET cust_token=?,cust_timestamp=? WHERE cust_email=?");
        $statement->execute(array($token, $now, strip_tags($_POST['cust_email'])));

        $message = '<p>' . LANG_VALUE_142 . '<br> <a href="' . BASE_URL . 'reset-password.php?email=' . $_POST['cust_email'] . '&token=' . $token . '">Click here</a>';

        $to      = $_POST['cust_email'];
        $subject = LANG_VALUE_143;
        $headers = "From: noreply@" . BASE_URL . "\r\n" .
            "Reply-To: noreply@" . BASE_URL . "\r\n" .
            "X-Mailer: PHP/" . phpversion() . "\r\n" .
            "MIME-Version: 1.0\r\n" .
            "Content-Type: text/html; charset=ISO-8859-1\r\n";

        mail($to, $subject, $message, $headers);


        //working code starts from here

        // $mail = new PHPMailer();
        // $mail->IsSMTP();
        // $mail->SMTPAuth = true;
        // $mail->SMTPSecure = 'tls';
        // $mail->Host = "smtp.gmail.com";
        // $mail->Port = 587;
        // $mail->IsHTML(true);
        // $mail->CharSet = 'UTF-8';
        // //$mail->SMTPDebug = 2; 
        // $mail->Username = "add your mail here";
        // $mail->Password = "your generated password";
        // $mail->SetFrom("add your mail here");
        // $mail->Subject =  LANG_VALUE_143;
        // $mail->Body = 'mail body';
        // $mail->AddAddress($_POST['cust_email']);
        // $mail->SMTPOptions = array('ssl' => array(
        //     'verify_peer' => false,
        //     'verify_peer_name' => false,
        //     'allow_self_signed' => false
        // ));
        // if (!$mail->Send()) {
        //     echo $mail->ErrorInfo;
        // } else {
        //     return 'Sent';
        // }

        //till here

        $success_message = $forget_password_message;
    }
}
?>

<div class="page-banner" style="background-color:#444;background-image: url(assets/uploads/<?php echo $banner_forget_password; ?>);">
    <div class="inner">
        <h1><?php echo LANG_VALUE_97; ?></h1>
    </div>
</div>

<div class="page">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="user-content">
                    <?php
                    if ($error_message != '') {
                        echo "<script>alert('" . $error_message . "')</script>";
                    }
                    if ($success_message != '') {
                        echo "<script>alert('" . $success_message . "')</script>";
                    }
                    ?>
                    <form action="" method="post">
                        <?php $csrf->echoInputField(); ?>
                        <div class="row">
                            <div class="col-md-4"></div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for=""><?php echo LANG_VALUE_94; ?> *</label>
                                    <input type="email" class="form-control" name="cust_email">
                                </div>
                                <div class="form-group">
                                    <label for=""></label>
                                    <input type="submit" class="btn btn-primary" value="<?php echo LANG_VALUE_4; ?>" name="form1">
                                </div>
                                <a href="login.php" style="color:#e4144d;"><?php echo LANG_VALUE_12; ?></a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>