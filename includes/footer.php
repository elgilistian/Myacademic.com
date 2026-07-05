</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

const menu=document.getElementById("menuToggle");

const sidebar=document.querySelector(".sidebar");

if(menu){

menu.addEventListener("click",function(){

sidebar.classList.toggle("show");

});

}

</script>

</body>

</html>