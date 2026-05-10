<?php

$message = "";
$signatureOutput = "";

if(isset($_POST['generate'])){

    $config = [
        "private_key_bits" => 2048,
        "private_key_type" => OPENSSL_KEYTYPE_RSA
    ];

    $res = openssl_pkey_new($config);

    openssl_pkey_export($res, $privateKey);

    $publicKey = openssl_pkey_get_details($res);
    $publicKey = $publicKey["key"];

    file_put_contents("private.key", $privateKey);
    file_put_contents("public.key", $publicKey);

    $message = "<div class='success'>✅ Key berhasil dibuat!</div>";
}

if(isset($_POST['sign'])){

    $dokumen = $_POST['dokumen'];

    $privateKey = file_get_contents("private.key");

    openssl_sign($dokumen, $signature, $privateKey, OPENSSL_ALGO_SHA256);

    $signatureOutput = base64_encode($signature);

    $message = "<div class='info'>✍️ Dokumen berhasil ditandatangani.</div>";
}

if(isset($_POST['verify'])){

    $dokumen = $_POST['verify_dokumen'];
    $signature = base64_decode($_POST['verify_signature']);

    $publicKey = file_get_contents("public.key");

    $result = openssl_verify(
        $dokumen,
        $signature,
        $publicKey,
        OPENSSL_ALGO_SHA256
    );

    if($result == 1){
        $message = "<div class='success'>✅ Dokumen VALID</div>";
    }else{
        $message = "<div class='danger'>❌ Dokumen TIDAK VALID / DIMODIFIKASI</div>";
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Web Verifikator Dokumen</title>

    <style>

        body{
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #4facfe, #00f2fe);
            padding: 40px;
        }

        .container{
            width: 700px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
        }

        h1{
            text-align: center;
            color: #333;
        }

        h3{
            color: #444;
            margin-top: 25px;
        }

        textarea{
            width: 100%;
            height: 120px;
            border-radius: 10px;
            border: 1px solid #ccc;
            padding: 10px;
            font-size: 14px;
        }

        button{
            background: #007bff;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 10px;
            font-size: 15px;
        }

        button:hover{
            background: #0056b3;
        }

        hr{
            margin-top: 30px;
            margin-bottom: 30px;
        }

        .success{
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .danger{
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .info{
            background: #d1ecf1;
            color: #0c5460;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .footer{
            text-align:center;
            margin-top:20px;
            color:#666;
            font-size:14px;
        }

    </style>

</head>
<body>

<div class="container">

    <h1>🔐 Web Verifikator Dokumen</h1>

    <?php echo $message; ?>

    <hr>

    <h3>1. Generate RSA Key</h3>

    <form method="post">
        <button type="submit" name="generate">
            Generate Key
        </button>
    </form>

    <hr>

    <h3>2. Tanda Tangani Dokumen</h3>

    <form method="post">

        <textarea name="dokumen">Transfer ke Budi: Rp 100.000</textarea>

        <br>

        <button type="submit" name="sign">
            Sign Dokumen
        </button>

    </form>

    <?php
    if($signatureOutput != ""){
    ?>

    <br>

    <label><b>Signature:</b></label>

    <textarea><?php echo $signatureOutput; ?></textarea>

    <?php
    }
    ?>

    <hr>

    <h3>3. Verifikasi Keaslian</h3>

    <form method="post">

        <label><b>Dokumen:</b></label>

        <textarea name="verify_dokumen">Transfer ke Andi: Rp 100.000</textarea>

        <br><br>

        <label><b>Signature:</b></label>

        <textarea name="verify_signature"></textarea>

        <br>

        <button type="submit" name="verify">
            Verifikasi
        </button>

    </form>

    <div class="footer">
        Praktikum Keamanan Informasi - Digital Signature RSA
    </div>

</div>

</body>
</html>