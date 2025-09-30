        <div id="footer">
            Copyright &copy; 2012 <?php echo $_layoutParams['configs']['app_company']; ?>
        </div>
    </div>

    <!--<script src="<?php echo $_layoutParams['root']; ?>libs/jquery/version/1.7.1/js/jquery-1.7.1.js" type="text/javascript"></script>
    <script src="<?php echo $_layoutParams['root']; ?>libs/jquery-plugin/jquery-validation/version/1.9.0/js/jquery.validate.js" type="text/javascript"></script>-->
    <script type="text/javascript">
        const _root_ = '<?php echo $_layoutParams['root']; ?>';
    </script>
    <?php if (isset($_layoutParams['js']) && count($_layoutParams['js'])): ?>
    <?php foreach ($_layoutParams['js'] as $js): ?>
    <script src="<?php echo $js; ?>" type="text/javascript"></script>
    <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>