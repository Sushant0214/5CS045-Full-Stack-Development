<?php
require_once 'function.php';

$topics = [
    [
        "id" => "1",
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQnPRxrk3zqu9ckkqtskD0XbgpsSXkNj4Jt5wUUisguIUEvbgHn5WGW9AY&s=10",
        "title" => "Unity",
        "desc" => "A lesson package where you can learn the basics of Unity and make a game.",
        "level" => "Moderate",
        "length" => "12 weeks"
    ],
    [
        "id" => "2",
        "image" => "https://s3-alpha.figma.com/hub/file/2167104317601928565/6fe8c744-e5e1-40f1-a462-9d1793090d6e-cover.png",
        "title" => "Figma",
        "desc" => "For designing and making mockups and ideas for websites.",
        "level" => "Beginner",
        "length" => "4 weeks"
    ],
    [
        "id" => "3",
        "image" => "https://thumb.wikimedia.org/wikipedia/commons/thumb/0/0c/Blender_logo_no_text.svg/3840px-Blender_logo_no_text.svg.png?utm_source=commons.wikimedia.org&utm_campaign=index&utm_content=thumbnail",
        "title" => "Blender",
        "desc" => "To create and render 3D models and sprites.",
        "level" => "Moderate",
        "length" => "20 weeks"
    ],
    [
        "id" => "4",
        "image" => "https://uxwing.com/wp-content/themes/uxwing/download/brands-and-social-media/canva-icon.png",
        "title" => "Canva",
        "desc" => "For making posters, designs, and slides.",
        "level" => "Easy",
        "length" => "2 weeks"
    ],
    [
        "id" => "5",
        "image" => "https://static.vecteezy.com/system/resources/thumbnails/029/721/171/small/css3-html5-and-js-logo-web-development-programming-free-vector.jpg",
        "title" => "Web Development",
        "desc" => "Teaching the basics of web development (HTML/CSS/JS).",
        "level" => "Beginner",
        "length" => "12 weeks"
    ]
];

$beginnerCourses = getCoursesByLevel($topics, "Beginner");
$courseSummaries = getCourseSummaries($topics);
$totalWeeks = getTotalWeeks($topics);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">

  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Edu</title>
  <link rel="stylesheet" href="Workshop2.css">
</head>
<body>

  <header class="site-header">
    <nav>
      <a href="#" class="logo">Otter <span>Studies</span></a>
      <ul class="nav-links">
        <li><a href="#about">About</a></li>
        <li><a href="#teaching">Topics</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <div class="content">
      <section class="hero">
<video width="580" height="300" controls poster="thumbnail.jpg">
  <source src="robin.mp4" type="video/mp4">

</video>
        <div class="hero-text">
          <h1>Otter Studies</h1>
          <p>A website designed to teach you some basics of your interests.</p>
          
        </div>
      </section>

      <section class="gallery-section" id="work">
        <h2>Topics</h2>

        <div class="gallery">
            <?php
foreach($topics as $t){
  echo "<article class='card'>
            <img src='{$t['image']}' alt='{$t['title']}'>
            <div class='card-body'>
              <p class='card-meta'>
              <span>{$t['id']}</span>
              {$t['title']}</p>
              <p>{$t['desc']}</p>             
            </div>
          </article>";
}
?>
        </div>
<br>
<h3>Beginner Courses</h3>
<div class="gallery">
<?php
$beginnerCourses = array_filter($topics,  fn($course) => ($course["level"]) === "Beginner");

foreach($beginnerCourses as $bc){
    echo "
    <article class='card'>
            <img src='{$bc['image']}' alt='{$bc['title']}'>
            <div class='card-body'>
              <p class='card-meta'><span></span>{$bc['title']}</p>
            
              <p>{$bc['desc']}</p>        
            </div>
          </article>";
}
?>
        </div> 
      </section>

    </div>

    <aside id="about">
      <h2>Project Idea</h2>

      <figure>
        <img src="https://i.pinimg.com/736x/65/ba/e7/65bae7592b4cb2ccfbd2eecdef9b54e9.jpg" alt="Image">
        <figcaption>Otter Studies</figcaption>
      </figure>

      <audio controls>
  <source src="If I Can Stop One Heart From Breaking Honkai Star Rail.mp3" type="audio/mpeg">
</audio>


      <p>These are the summary of the basic courses.</p>


<?php
     

echo "<ul>";
foreach ($courseSummaries as $cs) {
    echo "<li>{$cs}</li>";
}
echo "</ul>";

echo "<p>Total study time: {$totalWeeks} weeks</p>";

        ?>
    </aside>

  </main>

  <footer id="contact">
    <p>Herald College Kathmandu</p>
    <p class="footer-mail"><a href="#">sarayu@example.com</a></p>
    <small>Built for 5CS045 Full Stack Web Development, Week 1.</small>
  </footer>

</body>
</html>
