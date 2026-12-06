<?php 
$baseurl = BASEURL;
?>
<script>
  var baseUrl = "<?= $baseurl ?>";
  var myModule = "<?= $params ?>";
</script>

<?php 
    foreach ($links['js'] as $key => $JS) { 
        echo $JS;
    }
?> 
<script src="<?= $baseurl ?>public/main/js/main.js"></script>
<script src="<?= $baseurl.$params ?>/js/custom"></script>
<script src="<?= $baseurl ?>public/main/js/common.js"></script>
</body>
</html>
