
<?php
$comp_model = new SharedController;

$csrf_token = Csrf :: $token;

//Page Data Information from Controller
$data = $this->view_data;

//$rec_id = $data['__tableprimarykey'];
$page_id = Router::$page_id; //Page id from url

$view_title = $this->view_title;

$show_header = $this->show_header;
$show_edit_btn = $this->show_edit_btn;
$show_delete_btn = $this->show_delete_btn;
$show_export_btn = $this->show_export_btn;

?>

<section class="page">
    
    <?php
    if( $show_header == true ){
    ?>
    
    <div  class="bg-light p-3 mb-3">
        <div class="container">
            
            <div class="row ">
                
                <div class="col-12 comp-grid">
                    <h3 class="record-title">View  Nota Dinas Masuk</h3>
                    
                </div>
                
            </div>
        </div>
    </div>
    
    <?php
    }
    ?>
    
    <div  class="">
        <div class="container">
            
            <div class="row ">
                
                <div class="col-md-12 comp-grid">
                    
                    <?php $this :: display_page_errors(); ?>
                    
                    <div  class=" animated fadeIn">
                        <?php
                        
                        $counter = 0;
                        if(!empty($data)){
                        
                        
                        
                        $counter++;
                        ?>
                        <div class="page-records ">
                            <table class="table table-hover table-borderless table-striped">
                                <!-- Table Body Start -->
                                <tbody>
                                    
                                    <tr>
                                        <th class="title"> Id Nota Dinas :</th>
                                        <td class="value"> <?php echo $data['id_nota_dinas']; ?> </td>
                                    </tr>
                                    
                                    
                                    <tr>
                                        <th class="title"> Dari :</th>
                                        <td class="value"> <?php echo $data['dari']; ?> </td>
                                    </tr>
                                    
                                    
                                    <tr>
                                        <th class="title"> Kepada :</th>
                                        <td class="value"> <?php echo $data['kepada']; ?> </td>
                                    </tr>
                                    
                                    
                                    <tr>
                                        <th class="title"> Nomor Nota Dinas :</th>
                                        <td class="value"> <?php echo $data['nomor_nota_dinas']; ?> </td>
                                    </tr>
                                    
                                    
                                    <tr>
                                        <th class="title"> Tanggal Nota Dinas :</th>
                                        <td class="value"> <?php echo $data['tanggal_nota_dinas']; ?> </td>
                                    </tr>
                                    
                                    
                                    <tr>
                                        <th class="title"> Perihal :</th>
                                        <td class="value"> <?php echo $data['perihal']; ?> </td>
                                    </tr>
                                    
                                    
                                    <tr>
                                        <th class="title"> Tanggal Terima :</th>
                                        <td class="value"> <?php echo $data['tanggal_terima']; ?> </td>
                                    </tr>
                                    
                                    
                                    <tr>
                                        <th class="title"> File Nota Dinas :</th>
                                        <td class="value"> <?php echo $data['file_nota_dinas']; ?> </td>
                                    </tr>
                                    
                                    
                                    <tr>
                                        <th class="title"> Diterima Oleh :</th>
                                        <td class="value"><?php Html :: page_link_file($data['diterima_oleh']); ?></td>
                                    </tr>
                                    
                                    
                                    <tr>
                                        <th class="title"> Lampiran Disposisi :</th>
                                        <td class="value"><?php Html :: page_link_file($data['lampiran_disposisi']); ?></td>
                                    </tr>
                                    
                                    
                                </tbody>
                                <!-- Table Body End -->
                                <tfoot>
                                    <tr>
                                        
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="p-3">
                            
                            
                            <a class="btn btn-sm btn-info"  href="<?php print_link("nota_dinas_masuk/edit/$data[id_nota_dinas]"); ?>">
                                <i class="fa fa-edit"></i> 
                            </a>
                            
                            
                            <a class="btn btn-sm btn-danger recordDeletePromptAction"  href="<?php print_link("nota_dinas_masuk/delete/$data[id_nota_dinas]/?csrf_token=$csrf_token"); ?>" >
                                <i class="fa fa-times"></i> 
                            </a>
                            
                            
                            <button class="btn btn-sm btn-primary export-btn">
                                <i class="fa fa-save"></i> 
                            </button>
                            
                            
                        </div>
                        <?php
                        }
                        else{
                        ?>
                        <!-- Empty Record Message -->
                        <div class="text-muted p-3">
                            <i class="fa fa-ban"></i> No Record Found
                        </div>
                        <?php
                        }
                        ?>
                    </div>
                    
                </div>
                
            </div>
        </div>
    </div>
    
</section>
