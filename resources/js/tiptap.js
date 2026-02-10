import { Editor } from '@tiptap/core';
import StarterKit from '@tiptap/starter-kit';
import Image from '@tiptap/extension-image';
import Placeholder from '@tiptap/extension-placeholder';
import Underline from '@tiptap/extension-underline';
import Link from '@tiptap/extension-link';

// Custom Image Extension with Resize
const ResizableImage = Image.extend({
    addAttributes() {
        return {
            ...this.parent?.(),
            width: {
                default: null,
                renderHTML: attributes => {
                    return {
                        width: attributes.width,
                    }
                },
            },
            height: {
                default: null,
                renderHTML: attributes => {
                    return {
                        height: attributes.height,
                    }
                },
            },
        }
    },

    addNodeView() {
        return ({ node, editor, getPos }) => {
            const container = document.createElement('div');
            container.classList.add('image-resizer-container');
            container.style.cssText = 'position: relative; display: inline-block; max-width: 100%; margin: 1.5em auto;';

            const img = document.createElement('img');
            img.src = node.attrs.src;
            img.alt = node.attrs.alt || '';
            img.classList.add('editor-image');
            img.style.cssText = 'max-width: 100%; height: auto; border-radius: 0.5rem; display: block; cursor: pointer;';
            
            if (node.attrs.width) {
                img.style.width = node.attrs.width + 'px';
            }

            // Resize handle
            const resizeHandle = document.createElement('div');
            resizeHandle.classList.add('resize-handle');
            resizeHandle.style.cssText = `
                position: absolute;
                bottom: -5px;
                right: -5px;
                width: 20px;
                height: 20px;
                background: #3b82f6;
                border: 2px solid white;
                border-radius: 50%;
                cursor: nwse-resize;
                opacity: 0;
                transition: opacity 0.2s;
                z-index: 10;
                box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            `;

            // Show handle on hover
            container.addEventListener('mouseenter', () => {
                if (!editor.isEditable) return;
                resizeHandle.style.opacity = '1';
            });

            container.addEventListener('mouseleave', () => {
                resizeHandle.style.opacity = '0';
            });

            // Resize functionality
            let isResizing = false;
            let startX, startY, startWidth, startHeight;

            resizeHandle.addEventListener('mousedown', (e) => {
                if (!editor.isEditable) return;
                
                e.preventDefault();
                e.stopPropagation();
                
                isResizing = true;
                startX = e.clientX;
                startY = e.clientY;
                startWidth = img.offsetWidth;
                startHeight = img.offsetHeight;

                // Add resizing class
                container.classList.add('is-resizing');
                document.body.style.cursor = 'nwse-resize';
                document.body.style.userSelect = 'none';

                const onMouseMove = (e) => {
                    if (!isResizing) return;

                    const deltaX = e.clientX - startX;
                    const deltaY = e.clientY - startY;
                    
                    // Use the larger delta for proportional resize
                    const delta = Math.abs(deltaX) > Math.abs(deltaY) ? deltaX : deltaY;
                    
                    let newWidth = startWidth + delta;
                    
                    // Min and max constraints
                    const minWidth = 100;
                    const maxWidth = container.parentElement?.offsetWidth || 800;
                    
                    newWidth = Math.max(minWidth, Math.min(newWidth, maxWidth));
                    
                    img.style.width = newWidth + 'px';
                    img.style.height = 'auto';
                };

                const onMouseUp = () => {
                    if (!isResizing) return;
                    
                    isResizing = false;
                    container.classList.remove('is-resizing');
                    document.body.style.cursor = '';
                    document.body.style.userSelect = '';

                    // Update node attributes
                    const newWidth = img.offsetWidth;
                    const pos = getPos();
                    
                    editor.commands.updateAttributes('image', {
                        width: newWidth,
                    });

                    document.removeEventListener('mousemove', onMouseMove);
                    document.removeEventListener('mouseup', onMouseUp);
                };

                document.addEventListener('mousemove', onMouseMove);
                document.addEventListener('mouseup', onMouseUp);
            });

            // Click to select
            img.addEventListener('click', (e) => {
                if (!editor.isEditable) return;
                e.preventDefault();
                const pos = getPos();
                editor.commands.setNodeSelection(pos);
            });

            container.appendChild(img);
            container.appendChild(resizeHandle);

            return {
                dom: container,
                update: (updatedNode) => {
                    if (updatedNode.type.name !== 'image') {
                        return false;
                    }
                    
                    img.src = updatedNode.attrs.src;
                    img.alt = updatedNode.attrs.alt || '';
                    
                    if (updatedNode.attrs.width) {
                        img.style.width = updatedNode.attrs.width + 'px';
                    }
                    
                    return true;
                },
            };
        };
    },
});

export function initializeTiptapEditor() {
    console.log('Initializing Tiptap Editor with Resizable Images...');

    const editorElement = document.querySelector('#editor');
    const contentInput = document.querySelector('#content-input');
    const toolbar = document.querySelector('#tiptap-toolbar');

    if (!editorElement || !contentInput || !toolbar) {
        console.error('Required editor elements not found');
        return null;
    }

    const editor = new Editor({
        element: editorElement,
        extensions: [
            StarterKit.configure({
                heading: {
                    levels: [1, 2, 3],
                    HTMLAttributes: {
                        class: 'editor-heading'
                    }
                },
                bulletList: {
                    HTMLAttributes: {
                        class: 'list-disc list-outside ml-4'
                    }
                },
                orderedList: {
                    HTMLAttributes: {
                        class: 'list-decimal list-outside ml-4'
                    }
                },
                listItem: {
                    HTMLAttributes: {
                        class: 'ml-2'
                    }
                }
            }),
            ResizableImage.configure({
                inline: false,
                allowBase64: true,
                HTMLAttributes: {
                    class: 'editor-image',
                },
            }),
            Underline,
            Link.configure({
                openOnClick: false,
                HTMLAttributes: {
                    class: 'text-blue-600 underline hover:text-blue-700'
                }
            }),
            Placeholder.configure({
                placeholder: 'Mulai menulis konten berita di sini...',
            }),
        ],
        content: contentInput.value || '',
        onUpdate: ({ editor }) => {
            contentInput.value = editor.getHTML();
        },
        editorProps: {
            attributes: {
                class: 'prose prose-sm max-w-none focus:outline-none min-h-[350px]'
            }
        }
    });

    console.log('✓ Editor initialized successfully with resizable images!');

    // Build Toolbar
    buildToolbar(editor, toolbar);

    // Store globally for form reset
    window.tiptapEditor = editor;

    return editor;
}

function buildToolbar(editor, toolbar) {
    toolbar.innerHTML = '';

    function createButton(label, title, action, isActive = null) {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'toolbar-btn';
        btn.innerHTML = label;
        btn.title = title;
        
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            action();
        });

        if (isActive) {
            const updateState = () => {
                if (isActive()) {
                    btn.classList.add('is-active');
                } else {
                    btn.classList.remove('is-active');
                }
            };
            editor.on('transaction', updateState);
            editor.on('selectionUpdate', updateState);
            updateState();
        }

        return btn;
    }

    function createSeparator() {
        const sep = document.createElement('div');
        sep.className = 'toolbar-separator';
        return sep;
    }

    // Text formatting buttons
    toolbar.appendChild(createButton(
        '<strong>B</strong>', 
        'Bold (Ctrl+B)',
        () => editor.chain().focus().toggleBold().run(),
        () => editor.isActive('bold')
    ));
    
    toolbar.appendChild(createButton(
        '<em>I</em>', 
        'Italic (Ctrl+I)',
        () => editor.chain().focus().toggleItalic().run(),
        () => editor.isActive('italic')
    ));
    
    toolbar.appendChild(createButton(
        '<u>U</u>', 
        'Underline (Ctrl+U)',
        () => editor.chain().focus().toggleUnderline().run(),
        () => editor.isActive('underline')
    ));

    toolbar.appendChild(createSeparator());

    // Headings
    toolbar.appendChild(createButton(
        'H1', 
        'Heading 1',
        () => editor.chain().focus().toggleHeading({ level: 1 }).run(),
        () => editor.isActive('heading', { level: 1 })
    ));
    
    toolbar.appendChild(createButton(
        'H2', 
        'Heading 2',
        () => editor.chain().focus().toggleHeading({ level: 2 }).run(),
        () => editor.isActive('heading', { level: 2 })
    ));
    
    toolbar.appendChild(createButton(
        'H3', 
        'Heading 3',
        () => editor.chain().focus().toggleHeading({ level: 3 }).run(),
        () => editor.isActive('heading', { level: 3 })
    ));

    toolbar.appendChild(createSeparator());

    // Lists
    toolbar.appendChild(createButton(
        '• List', 
        'Bullet List',
        () => editor.chain().focus().toggleBulletList().run(),
        () => editor.isActive('bulletList')
    ));
    
    toolbar.appendChild(createButton(
        '1. List', 
        'Numbered List',
        () => editor.chain().focus().toggleOrderedList().run(),
        () => editor.isActive('orderedList')
    ));
    
    toolbar.appendChild(createButton(
        '"', 
        'Quote',
        () => editor.chain().focus().toggleBlockquote().run(),
        () => editor.isActive('blockquote')
    ));

    toolbar.appendChild(createSeparator());

    // Image Upload Button
    toolbar.appendChild(createButton(
        '🖼️', 
        'Insert Image (Drag corner to resize)', 
        () => {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = 'image/*';
            
            input.onchange = async (e) => {
                const file = e.target.files[0];
                if (!file) return;
                
                if (file.size > 5 * 1024 * 1024) {
                    alert('Ukuran gambar maksimal 5MB');
                    return;
                }
                
                if (!file.type.startsWith('image/')) {
                    alert('File harus berupa gambar');
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = (event) => {
                    const base64 = event.target.result;
                    editor.chain().focus().setImage({ src: base64 }).run();
                    
                    // Show hint
                    setTimeout(() => {
                        const notification = document.createElement('div');
                        notification.style.cssText = `
                            position: fixed;
                            bottom: 20px;
                            right: 20px;
                            background: #3b82f6;
                            color: white;
                            padding: 12px 20px;
                            border-radius: 8px;
                            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                            font-size: 14px;
                            z-index: 1000;
                            animation: slideInUp 0.3s ease-out;
                        `;
                        notification.textContent = '💡 Tip: Hover gambar dan drag sudut kanan bawah untuk resize';
                        document.body.appendChild(notification);
                        
                        setTimeout(() => {
                            notification.style.animation = 'slideOutDown 0.3s ease-out';
                            setTimeout(() => notification.remove(), 300);
                        }, 4000);
                    }, 300);
                };
                reader.readAsDataURL(file);
            };
            
            input.click();
        }
    ));

    // Link Button
    toolbar.appendChild(createButton(
        '🔗', 
        'Insert Link', 
        () => {
            const previousUrl = editor.getAttributes('link').href;
            const url = prompt('Masukkan URL:', previousUrl || '');
            
            if (url === null) return;
            
            if (url === '') {
                editor.chain().focus().unsetLink().run();
                return;
            }
            
            editor.chain().focus().setLink({ href: url }).run();
        },
        () => editor.isActive('link')
    ));

    toolbar.appendChild(createSeparator());

    // Undo/Redo
    toolbar.appendChild(createButton(
        '↶', 
        'Undo (Ctrl+Z)',
        () => editor.chain().focus().undo().run()
    ));
    
    toolbar.appendChild(createButton(
        '↷', 
        'Redo (Ctrl+Shift+Z)',
        () => editor.chain().focus().redo().run()
    ));

    console.log('✓ Toolbar created successfully!');
}