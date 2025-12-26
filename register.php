<?php
include ('connect.php');
?>
<?php
    if(isset($_POST['save'])){
        $reg_id= $_POST['reg_id'];
        $reg_name = $_POST['reg_name'];
        $reg_email = $_POST['reg_email'];
        $reg_ph = $_POST['reg_ph'];
        $reg_pass = $_POST['reg_pass'];
        $reg_add = $_POST['reg_add'];
        if($con){
            $sql = "INSERT INTO registration(reg_id, reg_name, reg_email, reg_ph, reg_pass, reg_add) VALUES ('$reg_id','$reg_name','$reg_email','$reg_ph','$reg_pass','$reg_add')";
        mysqli_query($con,$sql);
        header("Location:index.php");    
        }
    }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <link rel="stylesheet" href="style.css" />
</head>

<body>
    <section class="container">
        <div class="main-w3layouts wrapper">
            <h1> Registeration</h1>
            <div class="main-agileinfo">
                <div class="agileits-top">
                    <form action="#" class="form" method="post">
                        <input class="text-input" type="text" placeholder="Enter your first name" required>
                        <input class="text-input" type="text" placeholder="Enter your last name" required>
                        <input class="text-input" type="email" placeholder="Enter your email" required>
                        <input class="text-input" type="number" placeholder="Enter your tel:" required>
                        <input class="text-input" type="password" placeholder="Enter your password" required>
                        <input class="text-input" type="password" placeholder="Enter your confirm password" required>
                        <br>
                        <div class="wthree-text">
                            <label class="anim">
                                <input type="checkbox" class="checkbox" required="">
                                <span>I Agree To The Terms & Conditions</span>
                            </label>
                            <div class="clear"></div>
                        </div>

                        <div class="gender-box">
                            <h4>Gender</h4>
                            <div class="gender-option">
                                <div class="gender">
                                    <input type="radio" id="check-male" name="gender" checked />
                                    <label for="check-male">male</label>
                                </div>
                                <div class="gender">
                                    <input type="radio" id="check-female" name="gender" />
                                    <label for="check-female">Female</label>

                                </div>
                                <div class="gender">
                                    <input type="radio" id="check-other" name="gender" />
                                    <label for="check-other">Prefer Not To Say!</label>
                                </div>
                            </div>
                        </div>
                        <div class="input-box address">
                            <label>Address</label>
                            <input class="text-email" type="text" name="reg_add" placeholder="Address" required>

                            <div class="column">
                                <div class="select-box">
                                    <select>
                                        <option hidden>Country or National:</option>
                                        <option>Russia</option>
                                        <option>Myanmar</option>
                                        <option>China</option>
                                        <option>Thai</option>
                                    </select>
                                </div>
                                <input type="text-input" placeholder="Enter Your City" required />
                            </div>
                            <div class="column">
                                <input type="text-input" placeholder="Enter Your Region" required />
                                <input type="number" placeholder="Enter Postal Code" required />
                            </div>
                        </div>
                        <br>
                        <button type="submit" class="btn">Create Account.</button>
                        <a class="footer-link" href="login.php"><i class="fa fa-arrow-left"></i> Return login?</a>  
                    </form>
                </div>
            </div>
        </div>
    </section>
</body>