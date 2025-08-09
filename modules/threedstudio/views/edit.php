<?php init_head(); ?>
<link rel="stylesheet" href="<?php echo module_dir_url('threedstudio','assets/css/main.css');?>">

<div id="wrapper">
<?php echo form_open(admin_url('threedstudio/update_threedstudio/'), ['method' => 'post']); ?>
  <input type="hidden" name="json_data" id="data" value="">
  <input type="hidden" name="id" id="threedstudio_id" value="<?php echo $board->id?>">
  <input type="submit" id="btn_submit" class="d-none">
</form> 
	<div id="editor-container" style="height: 50vh;">

	</div>
</div>



<?php init_tail(); ?>

	<script type="importmap">
		{
			"imports": {
				"three": "<?php echo site_url('modules/threedstudio/assets/build/three.module.js'); ?>",
				"three/addons/": "<?php echo site_url('modules/threedstudio/assets/examples/jsm/'); ?>",
				"three/examples/": "<?php echo site_url('modules/threedstudio/assets/examples/'); ?>",
				"three-gpu-pathtracer": "<?php echo site_url('modules/threedstudio/assets/js/index.module.js'); ?>",
				"three-mesh-bvh": "https://cdn.jsdelivr.net/npm/three-mesh-bvh@0.7.4/build/index.module.js"
			}
			}
			</script>

	<script src="<?php echo module_dir_url('threedstudio','assets/examples/jsm/libs/draco/draco_encoder.js') ?>"></script>

	<link rel="stylesheet" href="<?php echo module_dir_url('threedstudio','assets/js/libs/codemirror/codemirror.css') ?>">
	<link rel="stylesheet"
		href="<?php echo module_dir_url('threedstudio','assets/js/libs/codemirror/theme/monokai.css') ?>">
	<script src="<?php echo module_dir_url('threedstudio','assets/js/libs/codemirror/codemirror.js') ?>"></script>
	<script src="<?php echo module_dir_url('threedstudio','assets/js/libs/codemirror/mode/javascript.js') ?>"></script>
	<script src="<?php echo module_dir_url('threedstudio','assets/js/libs/codemirror/mode/glsl.js') ?>"></script>

	<script src="<?php echo module_dir_url('threedstudio','assets/js/libs/esprima.js') ?>"></script>
	<script src="<?php echo module_dir_url('threedstudio','assets/js/libs/jsonlint.js') ?>"></script>

	<script src="<?php echo module_dir_url('threedstudio','assets/js/ffmeg.min.js')?>"></script>

	<link rel="stylesheet" href="<?php echo module_dir_url('threedstudio','assets/js/libs/codemirror/addon/dialog.css') ?>">
	<link rel="stylesheet"
		href="<?php echo module_dir_url('threedstudio','assets/js/libs/codemirror/addon/show-hint.css') ?>">
	<link rel="stylesheet" href="<?php echo module_dir_url('threedstudio','assets/js/libs/codemirror/addon/tern.css') ?>">

	<script src="<?php echo module_dir_url('threedstudio','assets/js/libs/codemirror/addon/dialog.js') ?>"></script>
	<script src="<?php echo module_dir_url('threedstudio','assets/js/libs/codemirror/addon/show-hint.js') ?>"></script>
	<script src="<?php echo module_dir_url('threedstudio','assets/js/libs/codemirror/addon/tern.js') ?>"></script>
	<script src="<?php echo module_dir_url('threedstudio','assets/js/libs/acorn/acorn.js') ?>"></script>
	<script src="<?php echo module_dir_url('threedstudio','assets/js/libs/acorn/acorn_loose.js') ?>"></script>
	<script src="<?php echo module_dir_url('threedstudio','assets/js/libs/acorn/walk.js') ?>"></script>
	<script src="<?php echo module_dir_url('threedstudio','assets/js/libs/ternjs/polyfill.js') ?>"></script>
	<script src="<?php echo module_dir_url('threedstudio','assets/js/libs/ternjs/signal.js') ?>"></script>
	<script src="<?php echo module_dir_url('threedstudio','assets/js/libs/ternjs/tern.js') ?>"></script>
	<script src="<?php echo module_dir_url('threedstudio','assets/js/libs/ternjs/def.js') ?>"></script>
	<script src="<?php echo module_dir_url('threedstudio','assets/js/libs/ternjs/comment.js') ?>"></script>
	<script src="<?php echo module_dir_url('threedstudio','assets/js/libs/ternjs/infer.js') ?>"></script>
	<script src="<?php echo module_dir_url('threedstudio','assets/js/libs/ternjs/doc_comment.js') ?>"></script>
	<script src="<?php echo module_dir_url('threedstudio','assets/js/libs/tern-threejs/threejs.js') ?>"></script>
	<script src="<?php echo module_dir_url('threedstudio','assets/js/libs/signals.min.js') ?>"></script>
	<script>
		var json_url = '<?php echo module_dir_url('threedstudio','assets/models/threejs_'.$board->id.'.json') ?>';
	</script>
	<script type="module" src="<?php echo module_dir_url('threedstudio','/assets/js/edit.js')?>"></script>


	<script>
		$(".menu-item-threedstudio").addClass('active');
		function threedstudioSaveData(json) {
			$('#data').val(JSON.stringify(json));
		
			setTimeout(() => {
				$("#btn_submit").click();
			}, 1000);
		}
	</script>
</body>

</html>