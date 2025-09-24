<!-- start Simple Custom CSS and JS -->
<script type="text/javascript">
jQuery(document).on('wpgbLoaded', function () {
  jQuery('.wpgb-hierarchical-list ul').show(); // 子カテゴリulを表示
  jQuery('.wpgb-hierarchy[aria-pressed="false"]').attr('aria-pressed', 'true'); // トグル状態を開く
});
</script>
<!-- end Simple Custom CSS and JS -->
