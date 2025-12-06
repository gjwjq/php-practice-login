<?php
  session_start();
  session_destroy();
?>
<script>
  alert('logout completed.')
  location.href = 'index.php'
</script>