<h1 class="">Dashboard</h1>
<style>
  #cover-image{
    width:calc(50%);
    height:40vh;
    object-position:center center;
  }
</style>
<hr>
<div class="row">
  <div class="col-12 col-sm-4 col-md-4">
    <div class="info-box">
      <span class="info-box-icon bg-gradient-dark elevation-1"><i class="fa fa-download"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">PAGE VISITS</span>
        <span class="info-box-number text-right h4">
           <?php $total = 50;  echo format_num($total); ?>
        </span>
      </div>
      <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
</div>
    <div class="col-12 col-sm-4 col-md-4">
    <div class="info-box">
      <span class="info-box-icon bg-gradient-primary elevation-1"><i class="fa fa-home"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">TOTAL DIVISIONS</span>
        <span class="iinfo-box-number text-right h4">
        <?php 
            $total = 0;
            echo format_num($total);
          ?>
          <?php ?>
        </span>
      </div>
      <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
  </div>
  <div class="col-12 col-sm-4 col-md-4">
    <div class="info-box">
      <span class="info-box-icon bg-gradient-dark elevation-1"><i class="fa fa-wifi"></i></span>

      <div class="info-box-content">
        <span class="info-box-text">TOTAL DEVICES</span>
        <span class="iinfo-box-number text-right h4">
        <?php 
            $total = 0;
            echo format_num($total);
          ?>
          <?php ?>
        </span>
      </div>
      <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
  </div>
  <div class="col-12 col-sm-4 col-md-4">
    <div class="info-box">
      <span class="info-box-icon bg-gradient-dark elevation-1"><i class="fas fa-th-list"></i></span>

      <div class="info-box-content">
        <span class="info-box-text">AVAILABLE VACANCIES</span>
        <span class="iinfo-box-number text-right h4">
        <?php 
            $total = 0;
            echo format_num($total);
          ?>
          <?php ?>
        </span>
      </div>
      <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
  </div>
  <div class="col-12 col-sm-4 col-md-4">
    <div class="info-box">
      <span class="info-box-icon bg-gradient-maroon elevation-1"><i class="fas fa-user-friends"></i></span>

      <div class="info-box-content">
        <span class="info-box-text">TOTAL PRODUCTS</span>
        <span class="iinfo-box-number text-right h4">
        <?php 
            $total = 0;
            echo format_num($total);
          ?>
          <?php ?>
        </span>
      </div>
      <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
  </div>
  <div class="col-12 col-sm-4 col-md-4">
    <div class="info-box">
      <span class="info-box-icon bg-gradient-warning elevation-1"><i class="fas fa-list"></i></span>

      <div class="info-box-content">
        <span class="info-box-text">TOTAL STAFF</span>
        <span class="iinfo-box-number text-right h4">
        <?php 
            $total = 0;
            echo format_num($total);
          ?>
          <?php ?>
        </span>
      </div>
      <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
  </div>
</div>