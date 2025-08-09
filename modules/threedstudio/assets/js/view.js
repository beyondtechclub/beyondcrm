
import * as THREE from 'three';
window.THREE = THREE;


import { Editor } from './Editor.js';
import { Viewport } from './Viewport.js';
import { Toolbar } from './Toolbar.js';
import { Script } from './Script.js';
import { Player } from './Player.js';
import { Sidebar } from './Sidebar.js';
import { Menubar } from './Menubar.js';
import { Resizer } from './Resizer.js';





		window.URL = window.URL || window.webkitURL;
			window.BlobBuilder = window.BlobBuilder || window.WebKitBlobBuilder || window.MozBlobBuilder;

			//

			const editor = new Editor();


			window.editor = editor; // Expose editor to Console
			window.THREE = THREE; // Expose THREE to APP Scripts and Console

			const viewport = new Viewport( editor );
            document.getElementById('editor-container').appendChild( viewport.dom );


			
			const player = new Player( editor );
            document.getElementById('editor-container').appendChild( player.dom );

			const sidebar = new Sidebar( editor );
            document.getElementById('editor-container').appendChild( sidebar.dom );

		

			const resizer = new Resizer( editor );
            document.getElementById('editor-container').appendChild( resizer.dom );
			$("#sidebar").remove();
		
			function onWindowResize() {

				editor.signals.windowResize.dispatch();

			}

			window.addEventListener( 'resize', onWindowResize );

			onWindowResize();

			

			//

			

