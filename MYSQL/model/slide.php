<?php
// 1. Kết nối server
require_once __DIR__ . '/connect.php';

// 2. Viết truy vấn SELECT
$slideSql = "SELECT id, name, image, description FROM products ORDER BY id ASC";

// 3. Thực thi truy vấn
$slideResult = mysqli_query($conn, $slideSql);
$slideCount = mysqli_num_rows($slideResult);
?>
<style>
.slideshow-container,
.slideshow-container * {
  box-sizing: border-box;
}
.mySlides {
  display: none;
  position: relative;
  height: 420px;
  background: #f2f2f2;
}
.slideshow-container img {
  display: block;
  width: 100%;
  height: 100%;
  object-fit: contain;
  vertical-align: middle;
}

/* Slideshow container */
.slideshow-container {
  width: 100%;
  max-width: 720px;
  position: relative;
  margin: auto;
}

/* Next & previous buttons */
.prev, .next {
  cursor: pointer;
  position: absolute;
  top: 50%;
  width: auto;
  padding: 16px;
  margin-top: -22px;
  color: white;
  font-weight: bold;
  font-size: 18px;
  transition: 0.6s ease;
  border-radius: 0 3px 3px 0;
  user-select: none;
  border: 0;
  background: transparent;
  z-index: 2;
}

/* Position the "next button" to the right */
.next {
  right: 0;
  border-radius: 3px 0 0 3px;
}

/* On hover, add a black background color with a little bit see-through */
.prev:hover, .next:hover {
  background-color: rgba(0,0,0,0.8);
}

/* Caption text */
.text {
  color: #f2f2f2;
  font-size: 15px;
  padding: 8px 12px;
  position: absolute;
  bottom: 8px;
  width: 100%;
  text-align: center;
}

/* Number text (1/3 etc) */
.numbertext {
  color: #f2f2f2;
  font-size: 12px;
  padding: 8px 12px;
  position: absolute;
  top: 0;
}

/* The dots/bullets/indicators */
.dot {
  cursor: pointer;
  height: 15px;
  width: 15px;
  padding: 0;
  border: 0;
  margin: 0 2px;
  background-color: #bbb;
  border-radius: 50%;
  display: inline-block;
  transition: background-color 0.6s ease;
}

.dot.active, .dot:hover {
  background-color: #717171;
}

.mySlides.active {
  display: block;
}

/* Fading animation */
.slide-fade {
  animation: slideFade 1.5s ease forwards;
}

@keyframes slideFade {
  from {opacity: .4} 
  to {opacity: 1}
}

/* On smaller screens, decrease text size */
@media only screen and (max-width: 300px) {
  .prev, .next,.text {font-size: 11px}
}

@media only screen and (max-width: 768px) {
  .mySlides {
    height: 300px;
  }
}

@media only screen and (max-width: 480px) {
  .mySlides {
    height: 220px;
  }
}
</style>

<div class="slideshow-container">

<?php
$index = 0;

// 4. Chuyển dữ liệu từ bảng sang mảng
// 5. Vòng lặp duyệt và hiển thị sản phẩm
while ($row = mysqli_fetch_assoc($slideResult)) {
    $isFirst = ($index === 0);
    $image = htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8');
    $name = htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8');
    $description = htmlspecialchars($row['description'] ?? '', ENT_QUOTES, 'UTF-8');
?>
<div class="mySlides slide-fade<?php echo $isFirst ? ' active' : ''; ?>" aria-hidden="<?php echo $isFirst ? 'false' : 'true'; ?>">
  <div class="numbertext"><?php echo $index + 1; ?> / <?php echo $slideCount; ?></div>
  <img src="../<?php echo $image; ?>" alt="<?php echo $name; ?>">
  <div class="text"><?php echo $name; ?> - <?php echo $description; ?></div>
</div>
<?php
    $index++;
}
?>

<button type="button" class="prev" onclick="plusSlides(-1)" aria-label="Sản phẩm trước">❮</button>
<button type="button" class="next" onclick="plusSlides(1)" aria-label="Sản phẩm sau">❯</button>

</div>
<br>

<div style="text-align:center">
<?php
for ($i = 1; $i <= $slideCount; $i++) {
?>
  <button type="button" class="dot<?php echo $i === 1 ? ' active' : ''; ?>" onclick="currentSlide(<?php echo $i; ?>)" aria-label="Hiển thị sản phẩm <?php echo $i; ?>"></button>
<?php
}
?>
</div>

<script>
let slideIndex = 1;
let autoSlideTimer;
const autoSlideDelay = 4000;

showSlides(slideIndex);
startAutoSlide();

function plusSlides(n) {
  showSlides(slideIndex += n);
  restartAutoSlide();
}

function currentSlide(n) {
  showSlides(slideIndex = n);
  restartAutoSlide();
}

function startAutoSlide() {
  clearInterval(autoSlideTimer);
  autoSlideTimer = setInterval(() => {
    showSlides(slideIndex += 1);
  }, autoSlideDelay);
}

function restartAutoSlide() {
  startAutoSlide();
}

function showSlides(n) {
  let i;
  let slides = document.getElementsByClassName("mySlides");
  let dots = document.getElementsByClassName("dot");
  if (slides.length === 0) return;

  if (n > slides.length) {slideIndex = 1}    
  if (n < 1) {slideIndex = slides.length}
  for (i = 0; i < slides.length; i++) {
    slides[i].classList.remove("active");
    slides[i].setAttribute("aria-hidden", "true");
  }
  for (i = 0; i < dots.length; i++) {
    dots[i].className = dots[i].className.replace(" active", "");
  }
  slides[slideIndex-1].classList.add("active");
  slides[slideIndex-1].setAttribute("aria-hidden", "false");
  if (dots[slideIndex-1]) {
    dots[slideIndex-1].className += " active";
  }
}

const slideshowContainer = document.querySelector(".slideshow-container");

if (slideshowContainer) {
  slideshowContainer.addEventListener("mouseenter", () => {
    clearInterval(autoSlideTimer);
  });

  slideshowContainer.addEventListener("mouseleave", () => {
    startAutoSlide();
  });

  slideshowContainer.addEventListener("focusin", () => {
    clearInterval(autoSlideTimer);
  });

  slideshowContainer.addEventListener("focusout", () => {
    startAutoSlide();
  });
}
</script>