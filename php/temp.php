<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tempertaur conversion</title>
    <style>
        
        *{margin: 0; padding: 0; box-sizing: border-box;}
        h1{text-align: center;line-height: 20vh; background-color: beige;}
        .main-div{
            width:100%;
            height:80vh;
            display:flex;
            justify-content:space-around;
            align-items:center;
            background-color: lightcyan;    
        }
        .left-div{
            margin-left: 5px ;
            margin-right: 5px;
            margin-top: 5%;
        }
        .left-side img{
            max-width:400px;
            height:auto
        }
        .right-div{
            width: 300px;
            height: 300px;
             background-color:beige;
             border-radius: 15px;
             display: flex;
             flex-direction: column;
             justify-content: center;
             align-items: center;
           }
        .input{
            width: 250px;
            height: 40px;
            padding: 5px;
            outline: none;
            border-radius: 1px solid grey;
            border-radius: 5px;
            }
       .selection{
        width: 100px;
        margin: 20px 0;
       }
       .btn{
        padding: 10px 16px;
        border-radius: 5px;
        outline: none;
        border: none;
        font-size: 0.9rem;
        background-color:lightblue ;
       }
    </style>
</head>
<body>
 <header>
    <h1>temperature conversation</h1>
    <div class="main-div">
        <div class="left-div">
          <img src="OIP.jpg">
        </div>
        <div class ="right-div">
            <form method="POST" ; action="">
               <input type="text" name="num" placeholder="enter your number ">
               <div class="selection">
                <label>cel</label>
                <input type="radio" name="units" value="cel">
                <label>feh</label>
                <input type="radio" name="units" value="feh">
               </div>
                <input type="submit" name="submit" value="convert now" class="btn" >
             </form>
            <div>
                <p> 
                    <?php
                     if(isset($_POST['submit'])){
                        $num=$_POST ['num'];
                        $temp=$_POST['units'];
                        if($temp == "cel"){
                            $result= $num *9 / 5  + 32;
                            echo"the conversion value of cel in far is ". $result;
                        }else{
                            $result= ($num - 32 )*5/9;
                            echo"the conversion value of far in cel is ". $result;
                        }
                     }
                     ?>
                </p>
            </div>

        </div>

    </div>
 </header>
    
</body>
</html>


