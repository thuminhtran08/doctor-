<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/login.css">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600&display=swap" rel="stylesheet">
    <title>Đăng nhập</title>
    <style>
        body, input, label, a, p {
            font-family: 'Be Vietnam Pro', sans-serif !important;
        }
        .header-text {
            font-weight: 600 !important;
        }
        .sub-text {
            font-weight: 300 !important;
        }
        .form-label {
            font-weight: 500 !important;
        }
    </style>
</head>
<body>
    <?php
    session_start();
    $_SESSION["user"] = "";
    $_SESSION["usertype"] = "";

    date_default_timezone_set('Asia/Ho_Chi_Minh');
    $date = date('Y-m-d');
    $_SESSION["date"] = $date;

    include("connection.php");

    if ($_POST) {
        $email    = $_POST['useremail'];
        $password = $_POST['userpassword'];

        $error = '<label for="promter" class="form-label">&nbsp;</label>';

        $result = $database->query("select * from webuser where email='$email'");
        if ($result->num_rows == 1) {
            $utype = $result->fetch_assoc()['usertype'];
            if ($utype == 'p') {
                $checker = $database->query("select * from patient where pemail='$email' and ppassword='$password'");
                if ($checker->num_rows == 1) {
                    $_SESSION['user']     = $email;
                    $_SESSION['usertype'] = 'p';
                    header('location: patient/index.php');
                } else {
                    $error = '<label for="promter" class="form-label" style="color:rgb(255,62,62);text-align:center;">Sai thông tin: Email hoặc mật khẩu không đúng.</label>';
                }
            } elseif ($utype == 'a') {
                $checker = $database->query("select * from admin where aemail='$email' and apassword='$password'");
                if ($checker->num_rows == 1) {
                    $_SESSION['user']     = $email;
                    $_SESSION['usertype'] = 'a';
                    header('location: admin/index.php');
                } else {
                    $error = '<label for="promter" class="form-label" style="color:rgb(255,62,62);text-align:center;">Sai thông tin: Email hoặc mật khẩu không đúng.</label>';
                }
            } elseif ($utype == 'd') {
                $checker = $database->query("select * from doctor where docemail='$email' and docpassword='$password'");
                if ($checker->num_rows == 1) {
                    $_SESSION['user']     = $email;
                    $_SESSION['usertype'] = 'd';
                    header('location: doctor/index.php');
                } else {
                    $error = '<label for="promter" class="form-label" style="color:rgb(255,62,62);text-align:center;">Sai thông tin: Email hoặc mật khẩu không đúng.</label>';
                }
            }
        } else {
            $error = '<label for="promter" class="form-label" style="color:rgb(255,62,62);text-align:center;">Không tìm thấy tài khoản với email này.</label>';
        }
    } else {
        $error = '<label for="promter" class="form-label">&nbsp;</label>';
    }
    ?>

    <center>
    <div class="container">
        <form action="" method="POST">
            <table border="0" style="margin: 0; padding: 0; width: 60%;">
                <tr>
                    <td>
                        <p class="header-text">Chào mừng trở lại!</p>
                    </td>
                </tr>
                <tr>
                    <td>
                        <p class="sub-text">Đăng nhập bằng thông tin của bạn để tiếp tục</p>
                    </td>
                </tr>
                <tr>
                    <td class="label-td">
                        <label for="useremail" class="form-label">Email</label>
                    </td>
                </tr>
                <tr>
                    <td class="label-td">
                        <input type="email" name="useremail" class="input-text" placeholder="Nhập địa chỉ email" required>
                    </td>
                </tr>
                <tr>
                    <td class="label-td">
                        <label for="userpassword" class="form-label">Mật khẩu</label>
                    </td>
                </tr>
                <tr>
                    <td class="label-td">
                        <input type="password" name="userpassword" class="input-text" placeholder="Nhập mật khẩu" required>
                    </td>
                </tr>
                <tr>
                    <td><br>
                        <?php echo $error ?>
                    </td>
                </tr>
                <tr>
                    <td>
                        <input type="submit" value="Đăng nhập" class="login-btn btn-primary btn">
                    </td>
                </tr>
                <tr>
                    <td>
                        <br>
                        <label class="sub-text" style="font-weight: 300;">Bạn chưa có tài khoản? </label>
                        <a href="signup.php" class="hover-link1 non-style-link">Đăng ký ngay</a>
                        <br><br><br>
                    </td>
                </tr>
            </table>
        </form>
    </div>
    </center>
</body>
</html>