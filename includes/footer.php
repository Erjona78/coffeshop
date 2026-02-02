<div class="footer">
<div class="share">
<a href="#" class="fab fa-facebook-f"></a>
<a href="#" class="fab fa-twitter"></a>
<a href="#" class="fab fa-instagram"></a>
<a href="#" class="fab fa-linkedin"></a>
<a href="#" class="fab fa-pinterest"></a>
</div>
<div class="credit" style="color:#fff;padding:2rem;">
&copy; <?= date('Y') ?> Lutova Caffe Shop. Te gjitha te drejtat e rezervuara.
</div>
</div>
<script>
document.getElementById('menu-btn')?.addEventListener('click', function() {
    document.querySelector('.navbar').classList.toggle('active');
});
</script>
<?= $extraScripts ?? '' ?>
</body>
</html>
