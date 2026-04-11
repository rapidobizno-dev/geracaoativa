<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <title>Confirmação de Subscrição</title>
</head>

<body style="font-family: Arial, sans-serif; background: #f7f7f7; padding: 30px;">
    <div style="max-width: 600px; background: white; margin: auto; border-radius: 10px; padding: 20px;">
        <h2 style="color: #111;">🎉 Obrigado por se subscrever!</h2>
        <p>Olá,</p>
            <p>Confirmamos a sua subscrição na nossa newsletter. A partir de agora, receberá as nossas principais novidades diretamente no seu e-mail.</p>
        <p>Se não fez esta subscrição, pode ignorar esta mensagem.</p>
        <hr style="margin: 20px 0;">
        <p style="font-size: 14px; color: #555;">© {{ date('Y') }} - {{ config('app.name') }} | Todos os direitos
            reservados</p>
    </div>
</body>

</html>
