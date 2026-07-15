<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php include 'links.php'?>
   
  

</head>
<style>
  *{
    margin: 0; padding: 0; box-sizing: border-box ; font-family:'poppins',sans-serif;
}
body{
    width: 100%;
    height: 100vh;
    background-color: #f4f4f4;
    display: flex;
    justify-content: center;
    align-items: center;
}
.main{
  display: flex;
  width: 900px;
  height: 500px;
  background-color: #fff;
  border-radius: 20px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.1);
  overflow: hidden;
}
.row{
  background-color: #1a73e8;
  color: white;
  padding: 40px;
  display: flex;
  width: 35%;
  justify-content:center;
  flex-direction: column;
  }
.register-right{
  width: 65%;
  padding: 40px;
  background-color: #ffffff;
  border-top-left-radius: 50px;
  border-bottom-left-radius: 50px;
  margin-left: -20px;

}
.row-register-form{
  width: 100px;
  padding: 12px;
  margin: 10px 0;
  background-color: #f1f1f1;
  border: none;
  border-radius: 8px;
}
.register{
  
}
</style>
<body>
   <div class="main">
    <div class="row">
      <div class="register-left">
        <h3>welcome</h3>
        <p>please fill the details carefully. this form change your life</p>
        <ahref="home.php">check form </a> 
        </br>
      </div>
      <div class ="register-right">
        <div class="tab-content" id="mytabcontent">
          <div class="tab-pane fade show active " id="home" role="tabpanel" aria-labelledby="home-tab">
            <h3 class="register-handing">apply for web developer post</h3>
            <form action="" method="post">
              <div class="row-register-form">
                <div class="col-md-6">
                  <div class="form-group">
                    <input type="text" class="form-control" placeholder="enter your name" name="user" value="" required/>
                  </div>
                   <div class="form-group">
                    <input type="text" class="form-control" placeholder="enter your name" name="user" value="" required/>
                  </div>
                   <div class="form-group">
                    <input type="text" class="form-control" placeholder="enter your qualification" name="user" value="" required/>
                  </div>
                   <div class="form-group">
                    <input type="text" class="form-control" placeholder="mobile number" name="user" value="" required/>
                  </div>
                   <div class="form-group">
                    <input type="text" class="form-control" placeholder="email id " name="user" value="" required/>
                  </div>
                   <div class="form-group">
                    <input type="text" class="form-control" placeholder="any refernace" name="user" value="" required/>
                  </div>
                   <div class="form-group">
                    <input type="text" class="form-control" placeholder="web developer" name="user" value="" required/>
                  </div>
                  <div class="register">
                    <input type="submit"  name="submit" value="register" class="btn">
                        </div>
                        
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
   </div>

  
</div>
</body>
</html>