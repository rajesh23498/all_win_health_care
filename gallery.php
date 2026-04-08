<?php include("header.php") ?>




<section class="page-title centred bg-color-1">
   <div class="pattern-layer">
      <div class="pattern-1" style="background-image: url(assets/images/shape/shape-70.html);"></div>
      <div class="pattern-2" style="background-image: url(assets/images/shape/shape-71.html);"></div>
   </div>
   <div class="auto-container">
      <div class="content-box">
         <div class="title">
            <h1>Gallery</h1>
         </div>
         <ul class="bread-crumb clearfix">
            <li><a href="index.php">Home</a></li>
            <li>Gallery</li>
         </ul>
      </div>
   </div>
</section>

<section>
   <div class="container gallery-container" >
     <div class="sec-title centred">
      <h2>Gallery</h2>                        
   </div>                      

   <div class="tz-gallery" >
    <div class="row">
      <div class="col-sm-12 col-md-4" >
        <a class="lightbox" href="assets/images/gallery/1.png">
          <img src="assets/images/gallery/1.png">
       </a>
    </div>
    <div class="col-sm-6 col-md-4">
     <a class="lightbox" href="assets/images/gallery/2.png">
       <img src="assets/images/gallery/2.png">
    </a>
 </div>
 <div class="col-sm-6 col-md-4">
  <a class="lightbox" href="assets/images/gallery/3.png">
    <img src="assets/images/gallery/3.png">
 </a>
</div>
<div class="col-sm-6 col-md-4">
   <a class="lightbox" href="assets/images/gallery/4.png">
    <img src="assets/images/gallery/4.png">
 </a>
</div>
<div class="col-sm-6 col-md-4">
   <a class="lightbox" href="assets/images/gallery/6.png">
    <img src="assets/images/gallery/6.png">
 </a>
</div> 
<div class="col-sm-6 col-md-4">
  <a class="lightbox" href="assets/images/gallery/5.png">
   <img src="assets/images/gallery/5.png">
</a>
</div>             
</div>
</div>
<div style="text-align: center; padding-top:40px;">
  <div class="more-btn"><a href="" class="theme-btn-one">View More<i class="icon-Arrow-Right"></i></a></div>
</div>
</div>
</section>


<script src="https://cdnjs.cloudflare.com/ajax/libs/baguettebox.js/1.8.1/baguetteBox.min.js"></script>
<script>
 baguetteBox.run('.tz-gallery');
</script>


<?php include("footer.php") ?>
