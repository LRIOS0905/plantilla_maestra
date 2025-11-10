<!DOCTYPE html>
<html>

<head>
    <title>Reporte de Técnico</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 0;
            padding: 0;
            font-size: 10pt;
        }

        .header {
            background-color: #007bff;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 18pt;
        }

        .container {
            padding: 30px;
        }

        .section-title {
            color: #007bff;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
            margin-top: 20px;
            margin-bottom: 15px;
            font-size: 14pt;
        }

        .data-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .data-grid td {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }

        .data-grid .label {
            width: 30%;
            font-weight: bold;
            color: #555;
        }

        .profile-box {
            text-align: center;
            width: 150px;
            float: right;
            margin-left: 20px;
        }

        .profile-box img {
            width: 100%;
            height: auto;
            border-radius: 50%;
            border: 3px solid #007bff;
        }

        .status-badge {
            background-color: <?php echo $data['tecnico']['status_color']; ?>;
            color: white;
            padding: 5px 10px;
            border-radius: 15px;
            display: inline-block;
            font-weight: bold;
        }

        .doc-images {
            margin-top: 30px;
            text-align: center;
        }

        .doc-images img {
            max-width: 45%;
            height: 200px;
            margin: 10px;
            border: 1px solid #ccc;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>REPORTE DE PERFIL TÉCNICO</h1>
        <p><?php echo $data['empresa_nombre']; ?></p>
    </div>

    <div class="container">

        <div class="profile-box">
            <?php if (!empty($data['tecnico']['img_perfil_url'])): ?>
                <img src="<?php echo $data['tecnico']['img_perfil_url']; ?>" alt="Foto Perfil">
            <?php endif; ?>
            <h2 style="font-size: 16pt; margin-top: 10px;"><?php echo $data['tecnico']['nombre']; ?></h2>
            <div class="status-badge"><?php echo $data['tecnico']['status_text']; ?></div>
        </div>

        <div style="margin-right: 170px;">
            <div class="section-title">Información General</div>
            <table class="data-grid">
                <tr>
                    <td class="label">ID Técnico:</td>
                    <td><?php echo $data['tecnico']['id_tecnico']; ?></td>
                </tr>
                <tr>
                    <td class="label">Cédula:</td>
                    <td><?php echo $data['tecnico']['cedula']; ?></td>
                </tr>
                <tr>
                    <td class="label">Teléfono:</td>
                    <td><?php echo $data['tecnico']['telefono']; ?></td>
                </tr>
                <tr>
                    <td class="label">Tecnología:</td>
                    <td><?php echo $data['tecnico']['tecnologia']; ?></td>
                </tr>
                <tr>
                    <td class="label">Fecha de Registro:</td>
                    <td><?php echo $data['tecnico']['fecha_creacion']; ?></td>
                </tr>
            </table>
        </div>

        <div style="clear: both;"></div>

        <div class="section-title">Documentación Digital</div>
        <div class="doc-images">
            <div style="display: inline-block; width: 48%; text-align: center;">
                <p style="font-weight: bold; margin-bottom: 5px;">Foto de Perfil</p>
                <?php if (!empty($data['tecnico']['img_perfil_url'])): ?>
                    <img src="<?php echo $data['tecnico']['img_perfil_url']; ?>" alt="Foto Perfil">
                <?php else: ?>
                    <p style="color: #999;">No disponible</p>
                <?php endif; ?>
            </div>
            <div style="display: inline-block; width: 48%; text-align: center;">
                <p style="font-weight: bold; margin-bottom: 5px;">Cédula de Identidad</p>
                <?php if (!empty($data['tecnico']['img_cedula_url'])): ?>
                    <img src="<?php echo $data['tecnico']['img_cedula_url']; ?>" alt="Foto Cédula">
                <?php else: ?>
                    <p style="color: #999;">No disponible</p>
                <?php endif; ?>
            </div>
        </div>

    </div>
</body>

</html>