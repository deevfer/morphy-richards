<!DOCTYPE html>
<html>
<head>
    <title>Morphy Richards</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f5f5f5; font-family: Arial, sans-serif;">

<table align="center" border="0" cellpadding="0" cellspacing="0" width="600" style="border-collapse: collapse; background-color: #ffffff;">
    <tr>
        <td style="padding: 20px 30px;">
            <div class="img" style="width:150px; margin:auto;">
                <img src="https://morphyrichards.com/cdn/shop/files/logo-1_3x_c909a20c-2d7b-43cf-9e5a-b1959b5d380f.png?v=1712856137&width=250" alt="" style="width:100%">
            </div>
            <h1 style="font-size: 24px; font-weight: bold; margin-bottom: 10px; text-align: center;">¡Mensaje enviado correctamente!</h1>
            <p style="font-size: 14px; text-align: center;">Hola, <span style="font-weight: bold; text-align: center;"><?php echo $name;?></span>, tu mensaje se ha enviado con éxito.</p>
            <p style="font-size: 14px; text-align: center;">El resumen de tus datos es:</p>
            <p style="font-size: 14px; text-align: center;">Empresa: <span style="font-weight: bold;"><?php echo $company;?></span></p>
            <p style="font-size: 14px; text-align: center;">Teléfono: <span style="font-weight: bold;"><?php echo $phone;?></span></p>
            <p style="font-size: 14px; text-align: center;">Correo: <span style="font-weight: bold;"><?php echo $email;?></span></p>
            <p style="font-size: 14px; text-align: center;">Asunto: <span style="font-weight: bold;"><?php echo $type;?></span></p>
            <p style="font-size: 14px; text-align: center;">Mensaje: <span style="font-weight: bold;"><?php echo $message;?></span></p>
            <p style="font-size: 14px; text-align: center;">¡Pronto uno de nuestros asesores te contactará!</p>
        </td>
    </tr>
    </tr>
</table>

</body>
</html>
