<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
    <?php


        // Task 1
    $categories = ["Laptops", "Phones", "Accessories", "Audio"];
    foreach ($categories as $c) {
    	echo "$c <br>";
    }

    //Task 2
    $product = [
    "name" => "Wireless Mouse",
    "price" => 850,
    "stock" => 12
];
foreach($product as $p => $key){
	echo "<br> $p: $key <br>";
}

//Task 3
$products3 = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
    ["id"=>103, "name"=>"Wireless Keyboard", "category"=>"Accessories", "price"=>1200, "stock"=>30],
    ["id"=>104, "name"=>"Adapter", "category"=>"Accessories", "price"=>100, "stock"=>10],
    ["id"=>105, "name"=>"Wired Earphones", "category"=>"Accessories", "price"=>400, "stock"=>7]];

//Task 4
    foreach($products3 as $p3){
    	echo "<br> {$p3["id"]} {$p3["name"]} {$p3["category"]} {$p3["price"]} {$p3["stock"]}";

    }

    //Task 5
    echo"<br>";
        $filteredPrice = array_filter($products3, function ($product) {
    return $product["price"] > 500;
});
        foreach($filteredPrice as $fps){
    	echo "<br> {$fps["id"]} {$fps["name"]} {$fps["category"]} {$fps["price"]} {$fps["stock"]}";
    }

    //Task 6
    echo"<br>";
        $filteredStock = array_filter($products3, function ($product) {
    return $product["stock"] < 10;
});
        foreach($filteredStock as $fs){
    	echo "<br> {$fs["id"]} {$fs["name"]} {$fs["category"]} {$fs["price"]} {$fs["stock"]}";
    }

    //Task 7
   echo "<br>";
$mapName = array_map(fn($m) => $m['name'], $products3);
foreach ($mapName as $map) {
    echo "<br> $map";
}

//Task 8
   echo "<br>";

$mapItems = array_map(
    fn($mi) => "{$mi['name']} - {$mi['price']}",
    $products3
);

foreach ($mapItems as $mpi) {
    echo "<br> $mpi";
}

//Task 9
echo "<br>";
$total = array_reduce(
    $products3,
    fn($carry, $item) => $carry + ($item['price'] * $item['stock']),
    0
);
echo " Total is $total <br>";


//Task 10
echo "<br>";
$inStockValueCount = array_reduce(
    $products3,
    fn($count, $item) => $count + ((($item['price'] * $item['stock']) > 0) ? 1 : 0),
    0
);
echo "Products with stock value greater than zero: $inStockValueCount";

//Task 11
    echo"<br>";
    $rev = array_reverse($products3);
    foreach($rev as $r){
    	echo "<br> {$r["id"]} {$r["name"]} {$r["category"]} {$r["price"]} {$r["stock"]}";
    }

    //Task12  
    echo "<br>";
  
      function formatPrice($pp){
        echo "Rs {$pp}";
    }
     formatPrice(67);

     //Task 13
     echo "<br>";
    
      
     function  getProductsUnderPrice($products3, $max){
     	return array_filter($products3, fn($a)=>$a['price']<=$max);
 }
	$b = getProductsUnderPrice($products3,1000);
	foreach($b as $d){
		echo "{$d['name']} <br>";
	}



    ?>


</body>
</html>
