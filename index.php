<!DOCTYPE html>
<html>
    <head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="includes/css/bootstrap-theme.css">
    <link rel="stylesheet" type="text/css" href="includes/css/font-awesome.css">
    <link rel="stylesheet" type="text/css" href="includes/css/style.css">
    
    
        <title> Create Your Own  </title>
    
    </head>
    <body>

<div class="div-container">    
    <div class="sidebar">
      <div id='cssmenu'>
                  <ul>
                     <div id="cyo">~ Create Your Own Design ~</div>
                     <li class='has-sub active'><a href='#'><i class="fa fa-upload"></i> UPLOAD IMAGE</a>
                        <ul>
                            <div class="div-submenu">
                              <i>Have your own image, logo or artwork? Upload it here.</i><br/><br/>
                              <input type="file" id="uploadImage" name="uploadImage" class="form-control input-sm" accept="image/*"/><br/><br/>
                              <i>Image formats:</i>
                              <div id="image-formats">
                                  <span class="label label-success">JPG</span>
                                  <span class="label label-success">PNG</span>
                                  <span class="label label-success">GIF</span>
                                  <span class="label label-success">SVG</span>
                                  <span class="label label-success">BMP</span>
                                  <span class="label label-success">JPG</span>
                                  <br/>
                              </div>
                              <div id="upload-terms">
                                  * On uploading one or several images, you agree to the terms on using these images. Making use of third party images or infringing somebody else's rights is unlawful.<br/><br/>
                                  <center><a href="#" data-toggle="modal" data-target=".terms-of-use-modal">TERMS OF USE</a></center>
                              </div>
                            </div>
                        </ul>
                     </li>

                     <li class='has-sub'><a href='#'><i class="fa fa-image"></i> IMAGE FILTERS</a>
                        <ul>
                          <div class="div-submenu form-horizontal sub-filter">
                          <i>Edit, enhance and manipulate your pictures easily.</i><br/><br/>
                            <div id="div-image-filters">
                              <div class="checkbox">
                                  <label>
                                    <input type="checkbox" id="grayscale" class="img-filter"> Grayscale
                                  </label>
                              </div>

                              <div class="checkbox">
                                  <label>
                                    <input type="checkbox" id="invert" class="img-filter"> Invert
                                  </label>
                              </div>

                              <div class="checkbox">
                                  <label>
                                    <input type="checkbox" id="sepia2" class="img-filter"> Sepia
                                  </label>
                              </div>

                              <div class="checkbox">
                                  <label>
                                    <input type="checkbox" id="blur" class="img-filter"> Blur
                                  </label>
                              </div>

                              <div class="checkbox">
                                  <label>
                                    <input type="checkbox" id="sharpen" class="img-filter"> Sharpen
                                  </label>
                              </div>

                              <div class="checkbox">
                                  <label>
                                    <input type="checkbox" id="emboss" class="img-filter"> Emboss
                                  </label>
                              </div><hr/>

                              <div class="checkbox">
                                <label>
                                  <input type="checkbox" id="brightness" class="img-filter"> Brightness
                                </label>
                              </div>

                              <div class="form-group">
                                <label for="brightness-value" class="col-sm-2 control-label">Value</label>
                                <div class="col-sm-10">
                                  <input type="range" id="brightness-value" value="10" min="0" max="255" class="img-filter">
                                </div>
                              </div><hr/>

                              <div class="checkbox">
                                <label>
                                  <input type="checkbox" id="remove-white" class="img-filter"> Remove White
                                </label>
                              </div>

                              <div class="form-group">
                                <label for="remove-white-threshold" class="col-sm-2 control-label">Threshold</label>
                                <div class="col-sm-10">
                                  <input type="range" id="remove-white-threshold" value="10" min="0" max="255" class="img-filter">
                                </div>
                              </div>
                              
                              <div class="form-group">
                                <label for="remove-white-distance" class="col-sm-2 control-label">Distance</label>
                                <div class="col-sm-10">
                                  <input type="range" id="remove-white-distance" value="10" min="0" max="255" class="img-filter">
                                </div>
                              </div><hr/>

                              <div class="checkbox">
                                <label>
                                  <input type="checkbox" id="noise" class="img-filter"> Noise
                                </label>
                              </div>

                              <div class="form-group">
                                <label for="noise-value" class="col-sm-2 control-label">Value</label>
                                <div class="col-sm-10">
                                  <input type="range" id="noise-value" value="10" min="0" max="1000" class="img-filter">
                                </div>
                              </div><hr/>

                              <div class="checkbox">
                                <label>
                                  <input type="checkbox" id="gradient-transparency" class="img-filter"> Gradient Transparency
                                </label>
                              </div>

                              <div class="form-group">
                                <label for="gradient-transparency-value" class="col-sm-2 control-label">Value</label>
                                <div class="col-sm-10">
                                  <input type="range" id="gradient-transparency-value" value="10" min="0" max="255" class="img-filter">
                                </div>
                              </div><hr/>

                              <div class="checkbox">
                                <label>
                                  <input type="checkbox" id="pixelate" class="img-filter"> Pixelate
                                </label>
                              </div>

                              <div class="form-group">
                                <label for="pixelate-value" class="col-sm-2 control-label">Value</label>
                                <div class="col-sm-10">
                                  <input type="range" id="pixelate-value" value="10" min="2" max="20" class="img-filter">
                                </div>
                              </div><hr/>

                              <div class="checkbox">
                                <label>
                                  <input type="checkbox" id="tint" class="img-filter"> Tint
                                </label>
                              </div>

                              <div class="form-group">
                                <label for="tint-color" class="col-sm-2 control-label">Color</label>
                                <div class="col-sm-10">
                                  <input type="color" id="tint-color" value="" class="form-control input-sm" class="img-filter">
                                </div>
                              </div>
                              
                              <div class="form-group">
                                <label for="tint-opacity" class="col-sm-2 control-label">Opacity</label>
                                <div class="col-sm-10">
                                  <input type="range" id="tint-opacity" min="0" max="1" value="0" step="0.1" class="img-filter">
                                </div>
                              </div><hr/>

                              <div class="checkbox">
                                <label>
                                  <input type="checkbox" id="multiply" class="img-filter"> Multiply
                                </label>
                              </div>

                              <div class="form-group">
                                <label for="multiply-color" class="col-sm-2 control-label">Color</label>
                                <div class="col-sm-10">
                                  <input type="color" id="multiply-color" value="" class="form-control input-sm" class="img-filter">
                                </div>
                              </div><hr/>

                              <div class="checkbox">
                                <label>
                                  <input type="checkbox" id="blend" class="img-filter"> Blend
                                </label>
                              </div>

                              <div class="form-group">
                                <label for="blend-mode" class="col-sm-2 control-label">Mode</label>
                                <div class="col-sm-10">
                                  <select id="blend-mode" name="blend-mode" class="form-control input-sm" class="img-filter">
                                    <option selected="" value="add">Add</option>
                                    <option value="diff">Diff</option>
                                    <option value="subtract">Subtract</option>
                                    <option value="multiply">Multiply</option>
                                    <option value="screen">Screen</option>
                                    <option value="lighten">Lighten</option>
                                    <option value="darken">Darken</option>
                                  </select>
                                </div>
                              </div>
                              <div class="form-group">
                                <label for="blend-color" class="col-sm-2 control-label">Color</label>
                                <div class="col-sm-10">
                                  <input type="color" id="blend-color" value="#00f900" class="form-control input-sm" class="img-filter">
                                </div>
                              </div><hr/>
                            </div>
                          </div>
                        </ul>
                     </li>
                     <li class='has-sub'><a href='#'><i class="fa fa-text-width"></i> ADD TEXT</a>
                        <ul>
                            <div class="div-submenu">
                                <i>Captions for your photos, quick and easy.</i><br/><br/>
                                <div class="col-md-10">
                                  <div class="input-group">
                                    <input type="text" class="form-control input-sm"  id="textInsert" name="textInsert" placeholder="Insert Text here">
                                    <span class="input-group-btn">
                                      <button class="btn btn-success btn-sm" type="button" id="btnText" ><i class="fa fa-text-width"></i></button>
                                    </span>
                                  </div>
                                </div>
                                <div class="col-md-2">
                                    <input type="color" id="text-color" value="" class="input-sm" title="Font color" class="form-control img-filter">
                                </div><br/><br/>
                            </div>
<!--                                <div class="form-group">
                                    <label for="text-color" class="col-sm-2 control-label"></label>
                                    <div class="col-sm-10">
                                      <input type="color" id="text-color" value="" class="input-sm">
                                    </div>
                                </div><br/>-->
                        </ul>
                     </li>
                     <li class='has-sub'><a href='#'><i class="fa fa-cog"></i> OTHER OPTIONS</a>
                        <ul>
                            <div class="div-submenu">
                                <button type="button" id="btnRotateleft" class="btn btn-success btn-sm" title="Rotate Left"><i class="fa fa-undo"></i></button>
                                <button type="button" id="btnRotateright" class="btn btn-success btn-sm" title="Rotate Right"><i class="fa fa-repeat"></i></button> || 

                                <button type="button" id="btnFlipx" class="btn btn-success btn-sm" title="Flip Horizontal" disabled="disabled"><i class="fa fa-arrows-h"></i></button>
                                <button type="button" id="btnFlipy" class="btn btn-success btn-sm" title="Flip Vertical" disabled="disabled"><i class="fa fa-arrows-v"></i></button> || 

                                <button type="button" id="btnZoomin" class="btn btn-success btn-sm" title="Zoom In" onclick="demo.zoomBy(0,0,10)" disabled="disabled"><i class="fa fa-search-plus"></i></button>
                                <button type="button" id="btnZoomout" class="btn btn-success btn-sm" title="Zoom Out" onclick="demo.zoomBy(0,0,-10)" disabled="disabled"><i class="fa fa-search-minus"></i></button> || 
                                
                                <button type="button" id="btnSendbackwards" class="btn btn-success btn-sm" title="Send Backwards"><i class="fa fa-backward"></i></button>
                                <button type="button" id="btnBringforward" class="btn btn-success btn-sm" title="Bring Forward"><i class="fa fa-forward"></i></button>
                                                                    
<!--                                    <button type="button" id="btnBringtofront" class="btn btn-success btn-xs" title="Bring to Front">BtF</button>-->
                                    <!--<button type="button" id="btnSendtoback" class="btn btn-success btn-xs" title="Send to Back">StB</button>-->
                                    
                            </div>
                        </ul>
                     </li>
                     <li class='has-sub active'><a href='#'><i class="fa fa-file-image-o"></i> ACTIVE TEMPLATE</a>
                        <ul>
                            <div class="div-submenu">
                             <img src="includes/img/1D/IPH6_1D-Personalize_1.png" class="img-presets"/>
                            </div>
                        </ul>
                     </li>
                     
                  </ul>
      </div>
    </div>

    <div class="content">
      <div id="div-canvasimage">
          <canvas id="canvasImage"></canvas>
      </div>
          <?php //require_once'lib/function.php'?>
      
    </div>

    <div class="buttonbar">
      <div id="div-buttons1">
          <a href="#" class="btn-link" title="Help"><i class="fa fa-question-circle fa-4x"></i></a><br/><br/>
      </div>
      <div id="div-buttons2">
          <button id="btnDelete" type="button" class="btn-link" title="Delete Item"><i class="fa fa-trash fa-3x"></i></button><br/><br/>
          <button id="btnReset" type="button" class="btn-link" title="Reset"><i class="fa fa-repeat fa-3x"></i></button><br/><br/>
          <button id="btnPreview" type="button" class="btn-link" title="Preview"><i class="fa fa-search fa-3x"></i></button><br/><br/>
          <a id="adownloadimage" class="btn-link" title="Download as Image"><i class="fa fa-download fa-3x"></i></a><br/><br/>
          <button id="btnSave" type="button" class="btn-link" title="Save"><i class="fa fa-floppy-o fa-3x"></i></button>
      </div>
    </div>  

</div>
        
        <div class="modal fade terms-of-use-modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
              
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
              <h5 class="modal-title" id="gridSystemModalLabel">Terms of Use</h5>
            </div>
              
            <div class="modal-body">
                <p>The use of the service offered by Ecell Global Ltd. requires you to submit your own design, image, photographs, text and other media content. By submitting the material, you agree that Ecell Global Ltd. may use the images, photographs, text, and other content, particularly modify, edit, showcase, and distribute said designs for the sole purpose of marketing or advertising the service and the products. Furthermore, you agree to grant us perpetual, worldwide, non-exclusive, and royalty-free right to execute the actions mentioned.</p><br>
                
                <p>In the strict observance of international laws on copyright, trademark, patent, intellectual property rights, and other existing international trade policies, you guarantee that the you own the full rights on the images, photographs, designs, text, and other content you submit or warrant a written permission from the publisher or rights owner of the content should it come from a third-party source mainly private individuals and entities. As the user, you recognize and are fully aware of the legal repercussions of submitting copied and stolen designs, and all other impermissible copyrighted materials and claiming them as one's original work. In line with that, you agree that you are completely responsible for all the content you submit and use in the site and the service.</p><br>
            
                <p>Ecell Global Ltd. reserves its absolute right to disallow the use or printing of materials and other media content that it finds legally and morally condemning as based on but not limited to the general guidelines laid out below:</p><br>
            
                <p>1. If the design or material has been proven to infringe copyright, trademark and patent laws, including intellectual property rights, or any right of a third party duly recognized by existing laws.</p><br>
            
                <p>2. If the design showcases pornographic, criminal and immoral depictions, especially of women and children for the purpose of exploiting them or putting their image and name in bad light. This also includes any exploitative references to children or any individual under 18 years of age with or without their consent or permission. </p><br>
            
                <p>3. If the content defames, harasses, threatens, or mars the name of an individual, group of people, or company which may be deemed libelous or slanderous. </p><br>
            
                <p>4. If the design marginalizes, or puts the name of ethnic groups, races, religions, persons with disabilities, and other groups and segments of the society in an unfavorable and demeaning condition.</p><br>
            
                <p>5. If the content glorifies crimes, immorality, and other morally challenging behaviors and reflects said actions as being correct and totally acceptable.</p><br>
            
                <p>6. If the design submitted contains computer viruses or other digitally-engineered software or programs intended to paralyze or damage the company's network and systems.</p><br>
            
                <p>7. Ecell Global Ltd. reserves all its rights not expressly granted in its Terms of Use and Agreement and all the content indicated therein. The company also reserves the right to alter any information on its Terms of Use and Agreement any time, and will be deemed effective immediately upon its approval for posting.</p>
            </div>
              
            <div class="modal-footer">
              <button type="button" class="btn btn-success btn-sm" data-dismiss="modal">OK</button>
            </div>
              
          </div>
        </div>
      </div>

</body>
        <script type="text/javascript" src="includes/js/jquery-1.10.2.min.js"></script>
        <script type="text/javascript" src="includes/js/bootstrap.js"></script>
        <script type="text/javascript" src="includes/js/fabric.js"></script>
        <script type="text/javascript" src="includes/js/cssmenu.js"></script>
        <script type="text/javascript" src="includes/js/main.js"></script>
</html> 