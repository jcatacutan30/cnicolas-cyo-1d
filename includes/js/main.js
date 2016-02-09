    var preset = "IPH6_1D-Personalize_1";
    var overlayimg = new Image();
        overlayimg.src = "includes/img/IPH6.png";
    var canvas = this.__canvas = new fabric.Canvas('canvasImage'),f = fabric.Image.filters;
    
    canvas.setHeight(overlayimg.naturalHeight);
    canvas.setWidth(overlayimg.naturalWidth);
    canvas.controlsAboveOverlay = true;
    
    setOverlayImage();
    setTemplate();
    

    
    document.getElementById('uploadImage').onchange = function handleImage(e) {
        var reader = new FileReader();
            reader.onload = function (event){
                var imgObj = new Image();
                imgObj.src = event.target.result;
                
                imgObj.onload = function () {
                    var image = new fabric.Image(imgObj);
                    image.set({
                          angle: 0,
                          padding: 0,
                          cornersize:10
                });
                    canvas.centerObject(image);
                    canvas.add(image);
                    canvas.renderAll();
                };
                
            };
          reader.readAsDataURL(e.target.files[0]); 
    };         
    
//    canvas.on("object:selected", function(options) {
//        options.target.bringToFront();
//    });
    
    if(preset == "IPH6_1D-Personalize_1") {
        $('#textName').removeAttr('disabled');
        $('#btnInsertName').removeAttr('disabled');
    }


    $('#uploadImage').change(function() {
        checkFileFormat(this);
    });
    
    $('#btnDelete').click(function() {
        canvas.getActiveObject().remove();
        $('#uploadImage').val("");
        $('#uploadImage').removeAttr('disabled');
        $('.img-filter').removeAttr('disabled');
        $('.img-filter').prop( "checked", false );
        $('#textInsert').removeAttr('disabled');
        $('#textInsert').val('');
        $('#text-color').removeAttr('disabled');
        $('#text-color').val('#000000');
        $('#textBgcolor').removeAttr('disabled');
        $('#textBgcolor').val('#ffffff');
        $('#scale-value').removeAttr('disabled');
    });

    $('#btnReset').click(function() {
        /*
       * clear canvas
       * enable button, inputs etc
       * clear inputs
       * 
       */
        canvas.clear();
        $('#uploadImage').val("");
        $('#uploadImage').removeAttr('disabled');
        $('.img-filter').removeAttr('disabled');
        $('.img-filter').prop( "checked", false );
        $('#textInsert').removeAttr('disabled');
        $('#textInsert').val('');
        $('#text-color').removeAttr('disabled');
        $('#text-color').val('#000000');
        $('#textBgcolor').removeAttr('disabled');
        $('#textBgcolor').val('#ffffff');
        $('#scale-value').removeAttr('disabled');
        canvas.setBackgroundColor(null, canvas.renderAll.bind(canvas));

        setOverlayImage();
        setTemplate();
    });

    $('#btnSave').click(function() {
        //saving hires image: w phone and wo phone
    });
    
    $('#btnPreview').on("click",function() {
        
        canvas.overlayImage = null;
        canvas.deactivateAll().renderAll();
        window.open(canvas.toDataURL('png'));
        setOverlayImage();
        
        //setTimeout(openPreviewImage,1000);
    });
    
    $('#adownloadimage').on("click",function() {
            
        downloadCanvas(this, 'canvasImage', 'image.png');
     });
     
    $('#btnText').click(function(){
        var color = $('#text-color').val();
        var text = new fabric.IText($('#textInsert').val(), { 
            fontFamily: "Lato", 
            fontSize : 150,
            textAlign: 'center',
            top: 100,
            left: 100,
            height : 40,
            fill: color
        });
        canvas.add(text);
        canvas.renderAll();
    });
  
   $('#text-color').change(function() {
      canvas.getActiveObject().set({fill: $('#text-color').val()});
   });
    
    $('#btnBringtofront').click(function() {
        canvas.getActiveObject().bringToFront();
    });

    $('#btnBringforward').click(function() {
        canvas.getActiveObject().bringForward();
    });

    $('#btnSendbackwards').click(function() {
        canvas.getActiveObject().sendBackwards();
    });

    $('#btnSendtoback').click(function() {
        canvas.getActiveObject().sendToBack();
    });
    
    $('#btnMoveUp').click(function() {
        activeObject.set({'top': '-=15px'});
    });
    
    $('#btnRotateleft').click(function() {
        var cangle = canvas.getActiveObject().getAngle();
        canvas.getActiveObject().setAngle(cangle-5);
        canvas.renderAll();
    });

    $('#btnRotateright').click(function() {
        var cangle = canvas.getActiveObject().getAngle();
        canvas.getActiveObject().setAngle(cangle+5);
        canvas.renderAll();
    });
    
    
    /* -------------------- Functions -------------------- */
    
    function openPreviewImage() {

        canvas.deactivateAll().renderAll();
        window.open(canvas.toDataURL('png'));
    }
    
    function checkFileFormat(fileinput)
    {
        var fileName  = fileinput.value;
        var fileExt = fileName.substr(fileName.lastIndexOf('.')+1);

        if ( (fileExt != "jpg" && fileExt != "jpeg" && fileExt != "png" && fileExt != "svg" && fileExt != "gif" && fileExt != "bmp"))
        {
            var error = "Invalid file format : "+ fileExt;
            alert(error);
            return false;
        }
        return true;
    }

    function downloadCanvas(link, canvasId, filename) {
            
        //canvas.overlayImage = null;
        canvas.deactivateAll().renderAll();
        link.href = document.getElementById(canvasId).toDataURL();
        link.download = filename;
        
        canvas.renderAll();
    }
    
    function canvasDefault() {
        canvas.item(0).lockMovementX = true;
        canvas.item(0).lockMovementY = true;
        canvas.hoverCursor = 'default';
        canvas.item(0).hasControls = canvas.item(0).hasBorders = false;
    }

   function setOverlayImage() {
       
        //for default unit
        canvas.setOverlayImage('includes/img/IPH6.png', canvas.renderAll.bind(canvas),{
            left: 0,
            top: 0, 
            width: canvas.width,
            height: canvas.height
        });
    }
    
    function setTemplate() {
        //for default 1D template
        fabric.Image.fromURL('includes/img/presets/IPH6_1D-Personalize_1.png', function(img) {
            image = img.set({ 
                left: 0, top: 0,
                width: canvas.width,
                height: canvas.height
            });
        
            canvas.add(image);
            canvasDefault();
            canvas.renderAll();
        });
    }
    
    //Image Filters 
    (function() {
        //fabric.Object.prototype.transparentCorners = false;
        var $ = function(id){return document.getElementById(id);};

        function applyFilter(index, filter) {
          var obj = canvas.getActiveObject();
          obj.filters[index] = filter;
          obj.applyFilters(canvas.renderAll.bind(canvas));
        }

        function applyFilterValue(index, prop, value) {
          var obj = canvas.getActiveObject();
          if (obj.filters[index]) {
            obj.filters[index][prop] = value;
            obj.applyFilters(canvas.renderAll.bind(canvas));
          }
        }

        canvas.on({
          'object:selected': function() {
            fabric.util.toArray(document.getElementsByTagName('input'))
                                .forEach(function(el){ el.disabled = false; });

            var filters = ['grayscale', 'invert', 'remove-white', 'sepia', 'sepia2',
                            'brightness', 'noise', 'gradient-transparency', 'pixelate',
                            'blur', 'sharpen', 'emboss', 'tint', 'multiply', 'blend'];

            for (var i = 0; i < filters.length; i++) {
              $(filters[i]).checked = !!canvas.getActiveObject().filters[i];
            }
          },
          'selection:cleared': function() {
            fabric.util.toArray(document.getElementsByTagName('input'))
                                .forEach(function(el){ el.disabled = true; });
          }
        });

      // Image filters
        $('grayscale').onclick = function() {
          applyFilter(0, this.checked && new f.Grayscale());
        };

        $('invert').onclick = function() {
          applyFilter(1, this.checked && new f.Invert());
        };

        $('remove-white').onclick = function () {
          applyFilter(2, this.checked && new f.RemoveWhite({
            threshold: $('remove-white-threshold').value,
            distance: $('remove-white-distance').value
          }));
        };

        $('remove-white-threshold').onchange = function() {
          applyFilterValue(2, 'threshold', this.value);
        };

        $('remove-white-distance').onchange = function() {
          applyFilterValue(2, 'distance', this.value);
        };

        /*$('sepia').onclick = function() {
          applyFilter(3, this.checked && new f.Sepia());
        };*/

        $('sepia2').onclick = function() {
          applyFilter(4, this.checked && new f.Sepia2());
        };

        $('brightness').onclick = function () {
          applyFilter(5, this.checked && new f.Brightness({
            brightness: parseInt($('brightness-value').value, 10)
          }));
        };

        $('brightness-value').onchange = function() {
          applyFilterValue(5, 'brightness', parseInt(this.value, 10));
        };

        $('noise').onclick = function () {
          applyFilter(6, this.checked && new f.Noise({
            noise: parseInt($('noise-value').value, 10)
          }));
        };

        $('noise-value').onchange = function() {
          applyFilterValue(6, 'noise', parseInt(this.value, 10));
        };

        $('gradient-transparency').onclick = function () {
          applyFilter(7, this.checked && new f.GradientTransparency({
            threshold: parseInt($('gradient-transparency-value').value, 10)
          }));
        };

        $('gradient-transparency-value').onchange = function() {
          applyFilterValue(7, 'threshold', parseInt(this.value, 10));
        };

        $('pixelate').onclick = function() {
          applyFilter(8, this.checked && new f.Pixelate({
            blocksize: parseInt($('pixelate-value').value, 10)
          }));
        };

        $('pixelate-value').onchange = function() {
          applyFilterValue(8, 'blocksize', parseInt(this.value, 10));
        };

        $('blur').onclick = function() {
          applyFilter(9, this.checked && new f.Convolute({
            matrix: [ 1/9, 1/9, 1/9,
                      1/9, 1/9, 1/9,
                      1/9, 1/9, 1/9 ]
          }));
        };

        $('sharpen').onclick = function() {
          applyFilter(10, this.checked && new f.Convolute({
            matrix: [  0, -1,  0,
                      -1,  5, -1,
                       0, -1,  0 ]
          }));
        };

        $('emboss').onclick = function() {
          applyFilter(11, this.checked && new f.Convolute({
            matrix: [ 1,   1,  1,
                      1, 0.7, -1,
                     -1,  -1, -1 ]
          }));
        };

        $('tint').onclick = function() {
          applyFilter(12, this.checked && new f.Tint({
            color: document.getElementById('tint-color').value,
            opacity: parseFloat(document.getElementById('tint-opacity').value)
          }));
        };

        $('tint-color').onchange = function() {
          applyFilterValue(12, 'color', this.value);
        };

        $('tint-opacity').onchange = function() {
          applyFilterValue(12, 'opacity', parseFloat(this.value));
        };

        $('multiply').onclick = function() {
          applyFilter(13, this.checked && new f.Multiply({
            color: document.getElementById('multiply-color').value
          }));
        };

        $('multiply-color').onchange = function() {
          applyFilterValue(13, 'color', this.value);
        };

        $('blend').onclick= function() { 
          applyFilter(14, this.checked && new f.Blend({
            color: document.getElementById('blend-color').value,
            mode: document.getElementById('blend-mode').value
          }));
        };

        $('blend-mode').onchange = function() {
          applyFilterValue(14, 'mode', this.value);
        };

        $('blend-color').onchange = function() {
          applyFilterValue(14, 'color', this.value);
        };
      })();