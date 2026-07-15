
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>calculater</title>
</head>
<style>
*{
    margin: 0; padding: 0; box-sizing: border-box;
}
h1{text-align: center;line-height: 10vh; background-color: lightslategray;}
.main{
    background-color: lightgrey;
    width: 100%;
    height: 80vh;
    display: flex;
    justify-content: space-around;
    align-items: center;

}
.cal{
     background-color: lightcyan;
    width: 300px;
    height:300px;
    display: flex;
    justify-content: space-around;
    align-items: center;
    flex-direction: column;
}
    .selection{
        padding: 10px 16px;
        border-radius: 5px;
        outline: none;
        border: none;
        font-size: 0.9rem;
        background-color:lightblue ;
         flex-direction: column;
         margin-left: 50px;
         margin-top: 25px;
       }
       .btn{
        padding: 10px 16px;
        border-radius: 5px;
        background-color: burlywood;
        margin-top: 15px;
        margin-left: 50px;

        font-size: 0.9rem;
        background-color:lightblue ;
       }
</style>

<body>
    <header>
        <h1>calculater</h1>
        <div class ="main">
            <div class="box">
                <form method="POST" action="">
                    <div class="cal">
                        <input type="text" name="num1" placeholder="enter the first number">
                        
                         <input type="text" name="num2" placeholder="enter the second number">
                         <div class="selecation">
                            <label>Add</label>
                            <input type="radio" name="units" value="addition">
                             <label>Sub</label>
                            <input type="radio" name="units" value="substraction">
                             <label>MUL</label>
                            <input type="radio" name="units" value="multiply">
                             <label>Div</label>
                            <input type="radio" name="units" value="divison">
                           </br>
                            <input type="submit" name="submit" value="calculate" class="btn">
                        </div>
                        <p>
                            <?php 
                            if(isset($_POST['submit'])){
                                $num1= $_POST['num1'];
                                 $num2= $_POST['num2'];
                                $cal = $_POST['units'];
                                if($cal=="addition"){
                                    $result = $num1 + $num2;
                                    echo"the addition of two no. is {$result}";
                                }elseif($cal=="substraction"){
                                     $result = $num1 - $num2;
                                    echo"the subtraction of two no. is {$result}";
                                }elseif($cal=="multiply"){
                                     $result = $num1 * $num2;
                                    echo"the multiply of two no. is {$result}";
                                }elseif($cal=="divison" ){
                                
                                     if($num2 != 0){
                                     $result = $num1 / $num2;
                                    echo"the divison of two no. is {$result}";}
                                    else {
                                     echo "<span style='color:red;'>Division by zero is not allowed.</span>";
                                    }

                                }
                            }
                            ?>
                        </p>
                    </div>

                </form>
            </div>
        </div>
    </header>
    
</body>
</html>