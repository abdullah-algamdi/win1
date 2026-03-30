<?php 
include './inc/db.php';
include './inc/form.php';



$sql = 'SELECT * FROM users ORDER BY RAND() LIMIT 1 ';
$result = mysqli_query($conn, $sql);
$users = mysqli_fetch_all($result, MYSQLI_ASSOC);

mysqli_free_result($result);
mysqli_close($conn);


?>

<?php include_once './parts/header.php' ; ?>

    <div class="container">


    <div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center bg-light">
    <div class="col-md-5 p-lg-5 mx-auto my-5">
      <h1 class="display-4 fw-normal">اربح مع عبدالله</h1>
      <p class="lead fw-normal">باقي على فتح التسجيل</p>
      <h3 id="countdown"> </h3>
        <p class="lead fw-normal"> للسحب على ربح نسخة مجانية من برنامج</p>
      <a class="btn btn-outline-secondary" href="#">Coming soon</a>
    </div>
    <div class="container">
    <ul class="list-group list-group-flush">
  <li class="list-group-item">تابع البث المباشر على اليوتيوب</li>
  <li class="list-group-item">سيتم فتح صفحة التسجيل هنا حيث ستقوم بتسجيل اسمك و ايميلك </li>
  <li class="list-group-item">بنهاية البث سيتم اختيار اسم واحد من قاعدة البيانات بشكل عشوائي</li>
  <li class="list-group-item">الرابح سيحصل على درجات اضافيه </li>
</ul>
</div>
  </div>


    <div class="position-relative  text-center ">
    <div class="col-md-5 p-lg-5 mx-auto my-5">
 



<form  action="<?php $_SERVER['PHP_SELF'] ?>" method="POST">
    <h3>الرجاء ادخل معلوماتك</h3>

  <div class="mb-3">
    <label for="firstname" class="form-label">الاسم الاول </label>
    <input type="text" name="firstname" class="form-control" id="firstname" value="<?php echo $firstname  ?>">
    <div  class="form-text error" ><?php echo $errors['firstnameError']?> </div>
  </div>


    <div class="mb-3">
    <label for="lastname" class="form-label">الاسم الاخير</label>
    <input type="text" name="lastname" class="form-control" id="lastname" value="<?php echo $lastname ?>">
    <div  class="form-text error" ><?php echo $errors['lastnameError']?></div>
  </div>



    <div class="mb-3">
    <label for="email" class="form-label">البريد الالكتروني</label>
    <input type="text" name="email" class="form-control" id="email" value="<?php echo $email  ?>">
    <div  class="form-text error" ><?php echo $errors['emailError']?></div>
  </div>

  <button type="submit" name="submit" class="btn btn-primary">ارسال المعلومات</button>
</form>
 </div>
  </div>


<div class="loader-con">
    <div id="loader">
        <canvas id="circularLoader" width="200" height="200"></canvas>
    </div>
</div>






<!-- Button trigger modal -->
 <div class="d-grid gap-2 col-6 mx-auto my-5">
<button type="button" id="winner" class="btn btn-primary">
  اختيار الرابح
</button>
</div>



<!-- Modal -->
<div class="modal fade" id="modal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">


<h5 class="modal-title" id="modalLabel">الرابح بالمسابقه  </h5>



        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <?php foreach ($users as $user): ?>

                    <h1 class="display-3 text-center modal-title"><?php echo htmlspecialchars($user['firstname']) . ' '. htmlspecialchars($user['lastname'])  ?>
       
       
                    <?php endforeach; ?>

      </div>
      <div class="modal-footer">
      </div>
    </div>
  </div>
</div>



<?php include_once './parts/footer.php';  ?>







