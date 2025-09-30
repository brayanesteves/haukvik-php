<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en">
<head>
    <title><?php echo isset($titulo) ? $titulo : "Sin titulo"; ?></title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf8" />
    <link href="<?php echo $_layoutParams['ruta_css']; ?>estilos.css" rel="stylesheet" type="text/css" />
</head>
<body>
    <div id="main">
        <div id="header">
            <h1><?php echo $_layoutParams['configs']['app_name']; ?></h1>
        </div>

        <noscript>
            <p>Para el correcto funcionamiento, debe tener el soporte de JavaScript habilitado.</p>
        </noscript>
        <?php if (isset($_error)): ?>
        <div id="error" class="error"><?php echo $_error; ?></div>
        <?php endif; ?>

        <?php if (isset($_mensaje)): ?>
        <div id="mensaje" class="mensaje"><?php echo $_mensaje; ?></div>
        <?php endif; ?>

        <div id="menu_top">
            <ul>
                <?php if (isset($_layoutParams['menu'])): ?>
                    <?php foreach ($_layoutParams['menu'] as $it): ?>
                        <?php if (isset($_layoutParams['item']) && $_layoutParams['item'] == $it['id']): ?>
                            <?php $_item_style = "current"; ?>
                        <?php else: ?>
                            <?php $_item_style = ""; ?>
                        <?php endif; ?>
                    <li><a class="<?php echo $_item_style; ?>" href="<?php echo $it['enlace']; ?>"><?php echo $it['titulo']; ?></a></li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
        </div>