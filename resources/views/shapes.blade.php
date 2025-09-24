
<!DOCTYPE html>
<html>
<head>
    <title>Shapes Area</title>
</head>
<body>
    <h1>Shapes  Calculated Area</h1>
    <ul>
        @foreach ($shapes as $shape)
            <li>Area : {{ $shape->area() }}</li>
            
        @endforeach


       
  
    </ul>
</body>
</html>
