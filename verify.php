<?php
include'header.php';
if (isset($_GET['email'], $_GET['vkey'])) {
    $email = (string) $_GET['email'];
    $vkey = (string) $_GET['vkey'];
    $matched = false;
    if (filter_var($email, FILTER_VALIDATE_EMAIL) && preg_match('/^[a-f0-9]{32}$/', $vkey)) {
        $used = bin2hex(random_bytes(16));
        $stid = oci_parse($con, 'UPDATE User1 SET vkey = :used WHERE Email = :email AND vkey = :vkey');
        oci_bind_by_name($stid, ':used', $used);
        oci_bind_by_name($stid, ':email', $email);
        oci_bind_by_name($stid, ':vkey', $vkey);
        if (oci_execute($stid) && oci_num_rows($stid) > 0) {
            $matched = true;
        }
    }
    if ($matched) {
        $success_message = 'Account confirmed';
        $success_message1 = 'You can sign in.';
    } else {
        $error_message = 'That confirmation link is not valid.';
    }
}

else
{
$error_message='Invalid approach, please use the link that has been send to your email.';


}

?>

<body>
    <br>
    <br>
    <br>
    <br>
    <br>

    <div class="container">
        <div class="box">
            <img src="logo.png" />
            <div class="box1">


                <div class="caption">

                    <p id="h2">
                        <b>
                            <?php
if(isset($success_message))
{
echo $success_message;
?>
                            <br>
                        </b>
                    </p>
                    <p id="p1">
                        <?php

echo $success_message1;

}
if(isset($error_message))
{
echo $error_message;
}
?>

                    </p>


                </div>

            </div>
            <div id="note" class="center">
                <a class="nav-link icon-user" id="navbar" data-toggle="modal" data-target="#elegantModalForm"
                    style="color:black;">Log In</a>
            </div>


        </div>
    </div>
    <br>
    <style>
    body {
        background-color: #f9fafb;

    }

    main {
        display: flex;
        flex-direction: column;
        justify-items: center;
        align-items: center;
        box-sizing: border-box;
    }

    .box {
        width: 40%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        border-top-left-radius: 17px;
        border-top-right-radius: 17px;
        border-bottom-right-radius: 17px;
        border-bottom-left-radius: 17px;
        background-color: rgb(121, 204, 219);
        margin-left: 22em;
    }



    .caption {
        text-align: center;
        margin-top: 3em;
        margin-bottom: 2.5em;
        margin-left: 4.2em;
        margin-right: 4.2em;
    }

    h2,
    p {
        margin: 0;
        font-family: sans-serif;
    }

    #h2 {
        font-size: 1.5rem;
        color: #000000;

    }

    #p1 {
        font-size: 1.2rem;
        color: #000000;

    }

    .box1 {
        width: 10% display: flex;
        flex-direction: column;
        margin-left: .5em;
        margin-right: .5em;
    }

    #note {
        color: snow;
        font-size: 1rem;
        font-family: sans-serif;
        text-align: center;
        cursor: pointer;
        margin-bottom: 2em;
    }
    </style>
    </style>
</body>
<?php include 'footer.php';?>