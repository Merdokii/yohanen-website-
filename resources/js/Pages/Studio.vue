<script setup>
import SiteHeader from '@/Components/SiteHeader.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { Canvas, FabricImage, Rect, Textbox, Circle, Triangle, Line, Path, loadSVGFromString, loadSVGFromURL, util, Control, controlsUtils, Object as FabricObject } from 'fabric';
import { 
    Download, ImagePlus, Save, Shirt, ShoppingBag, Type, 
    Trash2, Home, Box, LayoutTemplate, Undo, Redo, Palette, Check,
    Square, CircleIcon, TriangleIcon, Minus, Search, X, MousePointer2, ChevronRight,
    Layers, ArrowUpToLine, ArrowDownToLine, ArrowUp, ArrowDown
} from 'lucide-vue-next';
import { computed, nextTick, onBeforeUnmount, onMounted, ref, shallowRef, watch, markRaw } from 'vue';
import axios from 'axios';

const props = defineProps({
// ... (props here)
  categories: Array,
  productCategories: Array,
  products: Array,
  selectedProductSlug: String,
  loadedDesign: Object,
});

// -- UI State --
const activeTab = ref('products'); // products, text, art, shapes
const currentView = ref('front'); // 'front', 'back', 'left', 'right'
const selectedProductId = ref(null);
const selectedColor = ref('#ffffff');

// -- Form Data --
const sizes = ref({ S: 0, M: 1, L: 0, XL: 0, '2XL': 0 });
const isSaving = ref(false);

// -- Canvas & Fabric --
const canvasContainer = ref(null);
const canvasEl = ref(null);
const fabricCanvas = shallowRef(null);
const fileInput = ref(null);
const activeObject = shallowRef(null);

const designText = ref('YOHANANE');
const selectedFont = ref('Arial');
const textColor = ref('#000000');
const textFontSize = ref(40);
const textRotation = ref(0);
const textAlign = ref('center');
const isBold = ref(false);
const isItalic = ref(false);
const letterSpacing = ref(0);
const textOutlineWidth = ref(0);
const textOutlineColor = ref('#ffffff');
const textCurve = ref(0);

const canvasData = ref({ front: null, back: null, left: null, right: null });
const history = ref([]);
const historyIndex = ref(-1);

// Computed Product Data
const productsList = computed(() => props.products || []);
const activeProduct = computed(() => productsList.value.find(p => p.id === selectedProductId.value) || productsList.value[0]);

const availableVariants = computed(() => {
    return activeProduct.value?.print_options?.variants || [
        { color_name: 'White', hex: '#ffffff', front_image: null, back_image: null, left_image: null, right_image: null }
    ];
});

// The currently selected variant object based on selectedColor hex
const currentVariant = computed(() => {
    return availableVariants.value.find(v => v.hex === selectedColor.value) || availableVariants.value[0];
});

// The actual uploaded image for the current view (front, back, left, right)
const currentMask = computed(() => {
    const viewKey = `${currentView.value}_image`;
    if (currentVariant.value && currentVariant.value[viewKey]) {
        return currentVariant.value[viewKey];
    }
    // Fallback to placeholder if no image was uploaded for this view
    return `https://placehold.co/600x800/eeeeee/999999?text=${currentView.value}+not+uploaded`;
});

// The canvas covers the entire image frame so the user can place elements anywhere.
const printArea = computed(() => {
    return { top: '0%', left: '0%', width: '100%', height: '100%' };
});

// Pricing Logic
const totalQty = computed(() => Object.values(sizes.value).reduce((a, b) => a + Number(b), 0));
const unitPrice = computed(() => {
    const base = activeProduct.value?.base_price || 15.99;
    if (totalQty.value > 50) return base * 0.5;
    if (totalQty.value > 20) return base * 0.75;
    if (totalQty.value > 0) return base;
    return 0.00;
});
const totalPrice = computed(() => (totalQty.value * unitPrice.value).toFixed(2));

// Setup Custom Fabric Controls
const setupCustomControls = () => {
    const deleteIcon = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23ef4444' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cline x1='18' y1='6' x2='6' y2='18'%3E%3C/line%3E%3Cline x1='6' y1='6' x2='18' y2='18'%3E%3C/line%3E%3C/svg%3E";
    const cloneIcon = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%232563eb' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Crect x='9' y='9' width='13' height='13' rx='2' ry='2'%3E%3C/rect%3E%3Cpath d='M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1'%3E%3C/path%3E%3C/svg%3E";
    const rotateIcon = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%232563eb' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M21.5 2v6h-6M2.13 15.57a10 10 0 1 0 4.45-12.7L2 2'%3E%3C/path%3E%3C/svg%3E";
    const resizeIcon = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%232563eb' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7'%3E%3C/path%3E%3C/svg%3E";

    const createImg = (src) => { const img = document.createElement('img'); img.src = src; return img; };
    const deleteImg = createImg(deleteIcon);
    const cloneImg = createImg(cloneIcon);
    const rotateImg = createImg(rotateIcon);
    const resizeImg = createImg(resizeIcon);

    const createControlRenderer = (img) => {
        return function(ctx, left, top, styleOverride, fabricObject) {
            const size = 28;
            ctx.save();
            ctx.translate(left, top);
            ctx.shadowColor = 'rgba(0,0,0,0.15)';
            ctx.shadowBlur = 4;
            ctx.shadowOffsetY = 1;
            ctx.beginPath();
            ctx.arc(0, 0, size/2, 0, 2*Math.PI, false);
            ctx.fillStyle = 'white';
            ctx.fill();
            ctx.strokeStyle = '#e2e8f0';
            ctx.lineWidth = 1;
            ctx.stroke();
            ctx.restore();
            if (img.complete) {
                ctx.drawImage(img, left - size/4, top - size/4, size/2, size/2);
            }
        }
    };

    FabricObject.prototype.transparentCorners = false;
    FabricObject.prototype.cornerColor = 'transparent';
    FabricObject.prototype.cornerStrokeColor = 'transparent';
    FabricObject.prototype.borderColor = '#ffffff'; // White border like reference
    FabricObject.prototype.borderScaleFactor = 2; // Thicker border
    FabricObject.prototype.borderDashArray = null; // Ensure solid line
    FabricObject.prototype.padding = 0;
    FabricObject.prototype.cornerSize = 28;

    FabricObject.prototype.setControlsVisibility({
        mt: false, mb: false, ml: false, mr: false, mtr: false
    });

    if (!FabricObject.prototype.controls) {
        FabricObject.prototype.controls = controlsUtils.createObjectDefaultControls();
    }

    FabricObject.prototype.controls.tl = new Control({
        x: -0.5, y: -0.5, cursorStyle: 'pointer', cornerSize: 28,
        actionHandler: (eventData, transform) => {
            const target = transform.target;
            const canvas = target.canvas;
            canvas.remove(target);
            canvas.discardActiveObject();
            canvas.requestRenderAll();
            return true;
        },
        render: createControlRenderer(deleteImg)
    });

    FabricObject.prototype.controls.tr = new Control({
        x: 0.5, y: -0.5, cursorStyle: 'crosshair', cornerSize: 28,
        actionHandler: controlsUtils.rotationWithSnapping,
        actionName: 'rotate',
        render: createControlRenderer(rotateImg)
    });

    FabricObject.prototype.controls.bl = new Control({
        x: -0.5, y: 0.5, cursorStyle: 'pointer', cornerSize: 28,
        actionHandler: (eventData, transform) => {
            const target = transform.target;
            const canvas = target.canvas;
            target.clone().then((cloned) => {
                cloned.set({ left: target.left + 20, top: target.top + 20, evented: true });
                if (cloned.type === 'activeSelection') {
                    cloned.canvas = canvas;
                    cloned.forEachObject((obj) => { canvas.add(obj); });
                    cloned.setCoords();
                } else { canvas.add(cloned); }
                canvas.setActiveObject(cloned);
                canvas.requestRenderAll();
            });
            return true;
        },
        render: createControlRenderer(cloneImg)
    });

    FabricObject.prototype.controls.br = new Control({
        x: 0.5, y: 0.5, cursorStyle: 'nwse-resize', cornerSize: 28,
        actionHandler: controlsUtils.scalingEqually,
        actionName: 'scale',
        render: createControlRenderer(resizeImg)
    });
};

// Initialize Fabric
const initFabricCanvas = () => {
    setupCustomControls();

    if (fabricCanvas.value) {
        fabricCanvas.value.dispose();
    }
    
    // The canvas must perfectly match the size of the wrapper div to act as a clipping area
    const wrapper = document.getElementById('canvas-wrapper');
    let w = wrapper ? wrapper.clientWidth : 500;
    let h = wrapper ? wrapper.clientHeight : 600;
    if (w === 0) w = 500;
    if (h === 0) h = 600;

    fabricCanvas.value = markRaw(new Canvas(canvasEl.value, {
        width: w,
        height: h,
        selection: true,
        preserveObjectStacking: true,
    }));

    const syncSelection = (e) => {
        const obj = e.selected ? e.selected[0] : null;
        activeObject.value = obj ? markRaw(obj) : null;
        if (obj && obj.type === 'textbox') {
            designText.value = obj.text;
            textColor.value = obj.fill;
            selectedFont.value = obj.fontFamily;
            textFontSize.value = Math.round(obj.fontSize * obj.scaleX);
            textRotation.value = Math.round(obj.angle);
            textAlign.value = obj.textAlign;
            isBold.value = obj.fontWeight === 'bold';
            isItalic.value = obj.fontStyle === 'italic';
            letterSpacing.value = obj.charSpacing;
            textOutlineWidth.value = obj.strokeWidth || 0;
            textOutlineColor.value = obj.stroke || '#ffffff';
            textCurve.value = obj.path ? (obj.path.curveValue || 0) : 0;
            activeTab.value = 'text';
        }
    };

    fabricCanvas.value.on('selection:created', syncSelection);
    fabricCanvas.value.on('selection:updated', syncSelection);
    fabricCanvas.value.on('selection:cleared', () => { activeObject.value = null; });
    fabricCanvas.value.on('object:added', saveHistory);
    fabricCanvas.value.on('object:modified', (e) => {
        saveHistory();
        syncSelection({ selected: [e.target] }); // Update UI sliders if object was rotated/scaled via mouse
    });
    fabricCanvas.value.on('object:removed', saveHistory);
    
    saveHistory(); // initial state
};

// Apply Curve Path to Text
const applyCurveToText = (textObj) => {
    const curve = parseInt(textCurve.value);
    if (curve !== 0) {
        // Create an arc path
        // The more positive, the more it arcs up. Negative arcs down.
        // M 0 0 Q halfWidth curveHeight width 0
        const w = textObj.width;
        // Curve strength multiplier
        const strength = curve * 1.5; 
        const pathString = `M 0 0 Q ${w/2} ${-strength} ${w} 0`;
        const path = new Path(pathString);
        path.curveValue = curve;
        
        textObj.set({
            path: path,
            pathSide: 'left',
            pathAlign: 'center'
        });
    } else {
        textObj.set('path', null);
    }
};

// Tool Methods
const addText = () => {
    if (!designText.value) return;
    const text = new Textbox(designText.value, {
        left: fabricCanvas.value.width / 2,
        top: fabricCanvas.value.height / 2,
        originX: 'center',
        originY: 'center',
        width: 150,
        fontSize: parseInt(textFontSize.value) || 20,
        angle: parseInt(textRotation.value) || 0,
        fill: textColor.value,
        fontFamily: selectedFont.value,
        textAlign: textAlign.value,
        fontWeight: isBold.value ? 'bold' : 'normal',
        fontStyle: isItalic.value ? 'italic' : 'normal',
        charSpacing: parseInt(letterSpacing.value) || 0,
        stroke: textOutlineColor.value,
        strokeWidth: parseFloat(textOutlineWidth.value) || 0
    });
    
    applyCurveToText(text);
    
    fabricCanvas.value.add(text);
    fabricCanvas.value.setActiveObject(text);
    fabricCanvas.value.renderAll();
};

const updateText = () => {
    if (!activeObject.value) return;
    
    if (activeObject.value.type === 'textbox') {
        // When updating size via explicit input, reset scale and update fontSize
        activeObject.value.set({
            text: designText.value,
            fill: textColor.value,
            fontFamily: selectedFont.value,
            fontSize: parseInt(textFontSize.value) || 20,
            scaleX: 1,
            scaleY: 1,
            angle: parseInt(textRotation.value) || 0,
            textAlign: textAlign.value,
            fontWeight: isBold.value ? 'bold' : 'normal',
            fontStyle: isItalic.value ? 'italic' : 'normal',
            charSpacing: parseInt(letterSpacing.value) || 0,
            stroke: textOutlineColor.value,
            strokeWidth: parseFloat(textOutlineWidth.value) || 0
        });
        
        applyCurveToText(activeObject.value);
        
        fabricCanvas.value.renderAll();
        saveHistory();
    } else if (activeObject.value.type === 'group' || activeObject.value.type === 'path' || activeObject.value.type === 'rect' || activeObject.value.type === 'circle' || activeObject.value.type === 'triangle') {
        // Handle color changes for clipart and shapes
        const changeColor = (obj) => {
            if (obj.set) obj.set('fill', textColor.value);
            if (obj._objects) obj._objects.forEach(changeColor);
        };
        changeColor(activeObject.value);
        fabricCanvas.value.renderAll();
        saveHistory();
    }
};

const addShape = (type) => {
    let shape;
    const center = { left: fabricCanvas.value.width / 2, top: fabricCanvas.value.height / 2, originX: 'center', originY: 'center', fill: textColor.value };
    if (type === 'rect') shape = new Rect({ ...center, width: 80, height: 80 });
    if (type === 'circle') shape = new Circle({ ...center, radius: 40 });
    if (type === 'triangle') shape = new Triangle({ ...center, width: 80, height: 80 });
    if (shape) {
        fabricCanvas.value.add(shape);
        fabricCanvas.value.setActiveObject(shape);
        fabricCanvas.value.renderAll();
    }
};

const uploadImage = (event) => {
    const file = event.target.files?.[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = (e) => {
        FabricImage.fromURL(e.target.result).then(img => {
            img.scaleToWidth(fabricCanvas.value.width * 0.6);
            img.set({
                left: fabricCanvas.value.width / 2,
                top: fabricCanvas.value.height / 2,
                originX: 'center',
                originY: 'center'
            });
            fabricCanvas.value.add(img);
            fabricCanvas.value.setActiveObject(img);
            fabricCanvas.value.renderAll();
        });
    };
    reader.readAsDataURL(file);
    if(fileInput.value) fileInput.value.value = '';
};

const clipartCategories = [
    'Animals', 'Sports', 'Food', 'Occupations', 'Holidays', 'Nature', 'Shapes', 'Mascots', 'Religion', 'Military', 'Transport', 'School', 'Greek', 'Business'
];
const activeClipartCategory = ref('Animals');
const activeCategoryItems = ref([]);
const isLoadingClipart = ref(false);

const loadClipartForCategory = async (category) => {
    isLoadingClipart.value = true;
    try {
        const res = await fetch(`https://api.iconify.design/search?query=${category}&limit=30`);
        const data = await res.json();
        activeCategoryItems.value = (data.icons || []).map(icon => ({
            name: icon.split(':')[1].replace(/-/g, ' '),
            url: `https://api.iconify.design/${icon.replace(':', '/')}.svg`
        }));
    } catch (e) {
        console.error('Failed to load clipart', e);
        activeCategoryItems.value = [];
    }
    isLoadingClipart.value = false;
};

watch(activeClipartCategory, (newCat) => {
    loadClipartForCategory(newCat);
}, { immediate: true });

const addClipartFromUrl = (url) => {
    const colorHex = textColor.value.replace('#', '%23');
    loadSVGFromURL(`${url}?color=${colorHex}`).then(({ objects, options }) => {
        const obj = util.groupSVGElements(objects, options);
        obj.set({
            left: fabricCanvas.value.width / 2,
            top: fabricCanvas.value.height / 2,
            originX: 'center',
            originY: 'center',
            fill: textColor.value,
        });
        obj.scaleToWidth(100);
        fabricCanvas.value.add(obj);
        fabricCanvas.value.setActiveObject(obj);
        fabricCanvas.value.renderAll();
    });
};

const removeSelected = () => {
    const active = fabricCanvas.value.getActiveObject();
    if (active) {
        fabricCanvas.value.remove(active);
        fabricCanvas.value.discardActiveObject();
        fabricCanvas.value.renderAll();
    }
};

const bringToFront = () => {
    if (activeObject.value) {
        fabricCanvas.value.bringObjectToFront(activeObject.value);
        fabricCanvas.value.renderAll();
        saveHistory();
    }
};

const bringForward = () => {
    if (activeObject.value) {
        fabricCanvas.value.bringObjectForward(activeObject.value);
        fabricCanvas.value.renderAll();
        saveHistory();
    }
};

const sendBackwards = () => {
    if (activeObject.value) {
        fabricCanvas.value.sendObjectBackwards(activeObject.value);
        fabricCanvas.value.renderAll();
        saveHistory();
    }
};

const sendToBack = () => {
    if (activeObject.value) {
        fabricCanvas.value.sendObjectToBack(activeObject.value);
        fabricCanvas.value.renderAll();
        saveHistory();
    }
};

const clearCanvas = () => {
    fabricCanvas.value.clear();
    saveHistory();
};

// View Management
const switchView = async (view) => {
    if (currentView.value === view) return;
    
    // Save current view state
    if (fabricCanvas.value) {
        canvasData.value[currentView.value] = fabricCanvas.value.toJSON();
    }
    
    currentView.value = view;
    
    // Wait for Vue to update the background image (currentMask)
    await nextTick();
    
    if (fabricCanvas.value) {
        fabricCanvas.value.clear();
        
        // Load new view state
        if (canvasData.value[view]) {
            fabricCanvas.value.loadFromJSON(canvasData.value[view]).then(() => {
                fabricCanvas.value.renderAll();
            });
        } else {
            fabricCanvas.value.renderAll();
        }
    }
};

const changeProduct = async (product) => {
    selectedProductId.value = product.id;
    selectedColor.value = product.print_options?.variants?.[0]?.hex || '#ffffff';
    
    canvasData.value = { front: null, back: null, left: null, right: null };
    currentView.value = 'front';
    
    await nextTick();
    initFabricCanvas();
};

// History
const saveHistory = () => {
    if (!fabricCanvas.value) return;
    const state = JSON.stringify(fabricCanvas.value.toJSON());
    history.value = history.value.slice(0, historyIndex.value + 1);
    history.value.push(state);
    historyIndex.value++;
    if (history.value.length > 30) {
        history.value.shift();
        historyIndex.value--;
    }
};

const undo = () => {
    if (historyIndex.value > 0) {
        historyIndex.value--;
        fabricCanvas.value.loadFromJSON(JSON.parse(history.value[historyIndex.value]), () => {
            fabricCanvas.value.renderAll();
            fabricCanvas.value.fire('selection:cleared');
        });
    }
};

const saveDesign = async () => {
    isSaving.value = true;
    
    // Save current view state to ensure data object is fully up to date
    canvasData.value[currentView.value] = fabricCanvas.value.toJSON();
    
    const previewURL = fabricCanvas.value.toDataURL({ format: 'png', quality: 1, multiplier: 2 });

    try {
        // Step 1: Save the Design
        const saveRes = await axios.post('/studio/save', {
            product_id: activeProduct.value.id,
            name: `Design for ${activeProduct.value.name}`,
            design_payload: canvasData.value,
            preview_image: previewURL
        });

        const designId = saveRes.data.design.id;

        // Step 2: Add to Cart
        await axios.post('/studio/cart', {
            product_id: activeProduct.value.id,
            design_id: designId,
            quantity: totalQty.value,
            options: {
                sizes: sizes.value,
                color: selectedColor.value
            }
        });

        // Step 3: Redirect to Dashboard
        isSaving.value = false;
        router.visit('/customer/dashboard');
    } catch (error) {
        console.error("Failed to save and add to cart:", error);
        isSaving.value = false;
        alert("Failed to process your order. Please try again.");
    }
};

onMounted(() => {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('action') === 'upload') {
        activeTab.value = 'art';
    }

    if (props.loadedDesign) {
        selectedProductId.value = props.loadedDesign.product_id;
        canvasData.value = props.loadedDesign.design_payload;
        
        // Find the product to pick the first default color
        const product = productsList.value.find(p => p.id === props.loadedDesign.product_id);
        if (product) {
            selectedColor.value = product.print_options?.variants?.[0]?.hex || '#ffffff';
        }
    } else if (props.selectedProductSlug) {
        const product = productsList.value.find(p => p.slug === props.selectedProductSlug);
        if (product) {
            selectedProductId.value = product.id;
            selectedColor.value = product.print_options?.variants?.[0]?.hex || '#ffffff';
        } else if (productsList.value.length > 0) {
            selectedProductId.value = productsList.value[0].id;
            selectedColor.value = productsList.value[0].print_options?.variants?.[0]?.hex || '#ffffff';
        }
    } else if (productsList.value.length > 0) {
        selectedProductId.value = productsList.value[0].id;
        selectedColor.value = productsList.value[0].print_options?.variants?.[0]?.hex || '#ffffff';
    }
    
    nextTick(() => {
        initFabricCanvas();
        if (props.loadedDesign && canvasData.value[currentView.value]) {
            fabricCanvas.value.loadFromJSON(canvasData.value[currentView.value], () => {
                fabricCanvas.value.renderAll();
            });
        }
    });
    
    // Window resize observer to resize canvas if the printable area scales
    window.addEventListener('resize', () => {
        const wrapper = document.getElementById('canvas-wrapper');
        if (wrapper && fabricCanvas.value) {
            fabricCanvas.value.setDimensions({ width: wrapper.clientWidth, height: wrapper.clientHeight });
            fabricCanvas.value.renderAll();
        }
    });
});
</script>

<template>
    <Head title="Design Lab - YOHANANE">
        <link href="https://fonts.googleapis.com/css2?family=Abril+Fatface&amp;family=Bangers&amp;family=Bebas+Neue&amp;family=Caveat&amp;family=Cinzel&amp;family=Comfortaa&amp;family=Courgette&amp;family=Dancing+Script&amp;family=Fredoka+One&amp;family=Great+Vibes&amp;family=Josefin+Sans&amp;family=Kaushan+Script&amp;family=Lobster&amp;family=Montserrat:wght@400;700&amp;family=Oswald:wght@400;700&amp;family=Pacifico&amp;family=Playfair+Display:wght@400;700&amp;family=Poppins:wght@400;700&amp;family=Righteous&amp;family=Rubik+Mono+One&amp;display=swap" rel="stylesheet" />
    </Head>

    <div class="h-screen w-full flex flex-col bg-[#F3F4F6] text-slate-800 overflow-hidden font-sans select-none pt-24 relative">
        <SiteHeader class="z-20" />

        <!-- Design Lab Header -->
        <header class="h-16 bg-white/90 backdrop-blur-xl border-b border-slate-200/50 flex items-center justify-between px-6 shadow-sm z-10 shrink-0">
            <div class="flex items-center gap-4">
                <h1 class="text-xl font-extrabold text-slate-800 tracking-tight">Design Lab</h1>
                <span class="text-slate-400">/</span>
                <span class="text-sm font-bold text-[#64b70c] bg-[#64b70c]/10 px-3 py-1 rounded-full">{{ activeProduct?.name || 'Loading...' }}</span>
            </div>

            <div class="flex items-center gap-2">
                <!-- Layering Controls -->
                <div v-if="activeObject" class="flex items-center gap-1 bg-slate-50 border border-slate-200 rounded-lg p-1 mr-4 animate-in fade-in slide-in-from-right-4">
                    <button @click="bringToFront" class="h-8 w-8 rounded flex items-center justify-center text-slate-600 hover:bg-white hover:text-[#2563eb] hover:shadow-sm transition" title="Bring to Front">
                        <ArrowUpToLine class="h-4 w-4" />
                    </button>
                    <button @click="bringForward" class="h-8 w-8 rounded flex items-center justify-center text-slate-600 hover:bg-white hover:text-[#2563eb] hover:shadow-sm transition" title="Bring Forward">
                        <ArrowUp class="h-4 w-4" />
                    </button>
                    <button @click="sendBackwards" class="h-8 w-8 rounded flex items-center justify-center text-slate-600 hover:bg-white hover:text-[#2563eb] hover:shadow-sm transition" title="Send Backward">
                        <ArrowDown class="h-4 w-4" />
                    </button>
                    <button @click="sendToBack" class="h-8 w-8 rounded flex items-center justify-center text-slate-600 hover:bg-white hover:text-[#2563eb] hover:shadow-sm transition" title="Send to Back">
                        <ArrowDownToLine class="h-4 w-4" />
                    </button>
                </div>

                <button @click="undo" :disabled="historyIndex <= 0" class="inline-flex h-9 w-9 items-center justify-center rounded-full text-slate-500 hover:bg-slate-100 transition disabled:opacity-30">
                    <Undo class="h-5 w-5" />
                </button>
                <div class="w-px h-6 bg-slate-200 mx-2"></div>
                <button @click="clearCanvas" class="inline-flex h-10 items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-5 text-sm font-bold text-slate-600 hover:bg-rose-50 hover:text-rose-500 hover:border-rose-200 transition shadow-sm">
                    <Trash2 class="h-4 w-4" /> Clear
                </button>
            </div>
        </header>

        <div class="flex flex-1 overflow-hidden">
            <!-- 1. FAR LEFT TABS (Vertical Icon Bar) -->
            <aside class="w-24 bg-white/90 backdrop-blur-xl border-r border-slate-200/50 flex flex-col items-center py-4 gap-2 z-20 shadow-[2px_0_15px_rgba(0,0,0,0.03)] shrink-0 relative">
                <button @click="activeTab = 'products'" class="flex flex-col items-center justify-center w-20 h-20 rounded-xl transition" :class="activeTab === 'products' ? 'bg-[#1f6416] text-white shadow-md' : 'text-slate-500 hover:bg-slate-100'">
                    <Shirt class="h-7 w-7 mb-1.5" />
                    <span class="text-[10px] font-bold uppercase tracking-wide">Products</span>
                </button>
                <button @click="activeTab = 'text'" class="flex flex-col items-center justify-center w-20 h-20 rounded-xl transition" :class="activeTab === 'text' ? 'bg-[#1f6416] text-white shadow-md' : 'text-slate-500 hover:bg-slate-100'">
                    <Type class="h-7 w-7 mb-1.5" />
                    <span class="text-[10px] font-bold uppercase tracking-wide">Add Text</span>
                </button>
                <button @click="activeTab = 'art'" class="flex flex-col items-center justify-center w-20 h-20 rounded-xl transition" :class="activeTab === 'art' ? 'bg-[#1f6416] text-white shadow-md' : 'text-slate-500 hover:bg-slate-100'">
                    <ImagePlus class="h-7 w-7 mb-1.5" />
                    <span class="text-[10px] font-bold uppercase tracking-wide">Add Art</span>
                </button>
                <button @click="activeTab = 'shapes'" class="flex flex-col items-center justify-center w-20 h-20 rounded-xl transition" :class="activeTab === 'shapes' ? 'bg-[#1f6416] text-white shadow-md' : 'text-slate-500 hover:bg-slate-100'">
                    <Box class="h-7 w-7 mb-1.5" />
                    <span class="text-[10px] font-bold uppercase tracking-wide">Shapes</span>
                </button>
            </aside>

            <!-- 2. INNER LEFT DRAWER (Contextual Tools) -->
            <aside class="w-[320px] bg-white/70 backdrop-blur-2xl border-r border-slate-200/50 flex flex-col shrink-0 z-10 overflow-y-auto shadow-[4px_0_24px_rgba(0,0,0,0.02)] relative">
                <div class="p-6">

                    <!-- Products Tab -->
                    <div v-if="activeTab === 'products'" class="animate-in fade-in slide-in-from-left-4 duration-300">
                        <h2 class="text-sm font-black uppercase tracking-widest text-slate-800 mb-4">Swap Product</h2>
                        <div class="grid grid-cols-2 gap-3">
                            <button v-for="product in productsList" :key="product.id" @click="changeProduct(product)" class="flex flex-col items-center p-4 rounded-xl border-2 transition text-center" :class="selectedProductId === product.id ? 'border-[#64b70c] bg-[#64b70c]/5 text-[#1f6416]' : 'border-slate-100 hover:border-slate-300 bg-white text-slate-600'">
                                <Shirt class="h-8 w-8 mb-2" />
                                <span class="text-xs font-bold">{{ product.name }}</span>
                            </button>
                        </div>
                    </div>

                    <!-- Text Tab -->
                    <div v-if="activeTab === 'text'" class="animate-in fade-in slide-in-from-left-4 duration-300">
                        <h2 class="text-sm font-black uppercase tracking-widest text-slate-800 mb-4">Text Tool</h2>
                        
                        <div class="space-y-5">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Enter Text</label>
                                <textarea v-model="designText" @input="updateText" rows="3" placeholder="Enter text..." class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm text-slate-800 focus:border-[#64b70c] focus:ring-2 focus:ring-[#64b70c]/20 resize-none"></textarea>
                            </div>

                            <button v-if="!activeObject || activeObject.type !== 'textbox'" @click="addText" class="w-full bg-gradient-to-r from-[#1f6416] to-[#64b70c] hover:from-[#145010] hover:to-[#559a0a] text-white font-bold py-3 px-4 rounded-xl shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2">
                                <Type class="h-5 w-5" /> Add Text
                            </button>

                            <!-- Formatting (only shows when text is selected or preparing to add) -->
                            <div class="p-5 bg-slate-50 border border-slate-100 rounded-xl space-y-4">
                                <!-- Font & Color -->
                                <div class="grid grid-cols-[1fr_auto] gap-3">
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Font Family</label>
                                        <select v-model="selectedFont" @change="updateText" class="w-full bg-white border border-slate-200 rounded-lg p-2 text-sm text-slate-800 focus:border-[#64b70c]" :style="{ fontFamily: selectedFont }">
                                            <option value="Arial">Arial</option>
                                            <option value="Abril Fatface" style="font-family: 'Abril Fatface'">Abril Fatface</option>
                                            <option value="Bangers" style="font-family: 'Bangers'">Bangers</option>
                                            <option value="Bebas Neue" style="font-family: 'Bebas Neue'">Bebas Neue</option>
                                            <option value="Caveat" style="font-family: 'Caveat'">Caveat</option>
                                            <option value="Cinzel" style="font-family: 'Cinzel'">Cinzel</option>
                                            <option value="Comfortaa" style="font-family: 'Comfortaa'">Comfortaa</option>
                                            <option value="Courgette" style="font-family: 'Courgette'">Courgette</option>
                                            <option value="Dancing Script" style="font-family: 'Dancing Script'">Dancing Script</option>
                                            <option value="Great Vibes" style="font-family: 'Great Vibes'">Great Vibes</option>
                                            <option value="Josefin Sans" style="font-family: 'Josefin Sans'">Josefin Sans</option>
                                            <option value="Kaushan Script" style="font-family: 'Kaushan Script'">Kaushan Script</option>
                                            <option value="Lobster" style="font-family: 'Lobster'">Lobster</option>
                                            <option value="Montserrat" style="font-family: 'Montserrat'">Montserrat</option>
                                            <option value="Oswald" style="font-family: 'Oswald'">Oswald</option>
                                            <option value="Pacifico" style="font-family: 'Pacifico'">Pacifico</option>
                                            <option value="Playfair Display" style="font-family: 'Playfair Display'">Playfair Display</option>
                                            <option value="Poppins" style="font-family: 'Poppins'">Poppins</option>
                                            <option value="Righteous" style="font-family: 'Righteous'">Righteous</option>
                                            <option value="Rubik Mono One" style="font-family: 'Rubik Mono One'">Rubik Mono One</option>
                                            <option value="Impact">Impact</option>
                                            <option value="Comic Sans MS">Comic Sans MS</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Color</label>
                                        <input v-model="textColor" @input="updateText" type="color" class="h-[38px] w-12 cursor-pointer bg-white border border-slate-200 rounded-lg p-1" />
                                    </div>
                                </div>

                                <!-- Text Outline -->
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Text Outline</label>
                                    <div class="grid grid-cols-[1fr_auto] gap-3">
                                        <input type="range" v-model="textOutlineWidth" min="0" max="10" step="0.5" @input="updateText" class="w-full accent-[#64b70c]" />
                                        <input v-model="textOutlineColor" @input="updateText" type="color" class="h-[38px] w-12 cursor-pointer bg-white border border-slate-200 rounded-lg p-1" />
                                    </div>
                                </div>

                                <!-- Text Curve -->
                                <div>
                                    <div class="flex justify-between mb-1">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Text Curve / Arch</label>
                                        <span class="text-[10px] font-bold text-slate-700">{{ textCurve > 0 ? 'Arch Up' : (textCurve < 0 ? 'Arch Down' : 'Straight') }}</span>
                                    </div>
                                    <input type="range" v-model="textCurve" min="-100" max="100" step="1" @input="updateText" class="w-full accent-[#64b70c]" />
                                    <div class="flex justify-between text-[8px] text-slate-400 mt-1 uppercase font-bold">
                                        <span>Down</span>
                                        <span>None</span>
                                        <span>Up</span>
                                    </div>
                                </div>

                                <!-- Styling Toggles -->
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Style & Alignment</label>
                                    <div class="flex items-center gap-2">
                                        <button @click="isBold = !isBold; updateText()" class="flex-1 h-9 flex items-center justify-center border border-slate-200 rounded-lg font-bold" :class="isBold ? 'bg-slate-800 text-white border-slate-800' : 'bg-white text-slate-600 hover:bg-slate-100'">B</button>
                                        <button @click="isItalic = !isItalic; updateText()" class="flex-1 h-9 flex items-center justify-center border border-slate-200 rounded-lg italic font-serif" :class="isItalic ? 'bg-slate-800 text-white border-slate-800' : 'bg-white text-slate-600 hover:bg-slate-100'">I</button>
                                        <div class="w-px h-6 bg-slate-200"></div>
                                        <button @click="textAlign = 'left'; updateText()" class="flex-1 h-9 flex items-center justify-center border border-slate-200 rounded-lg" :class="textAlign === 'left' ? 'bg-slate-800 text-white border-slate-800' : 'bg-white text-slate-600 hover:bg-slate-100'"><span class="block w-4 h-0.5 bg-current mb-1"></span><span class="block w-2 h-0.5 bg-current"></span></button>
                                        <button @click="textAlign = 'center'; updateText()" class="flex-1 h-9 flex items-center justify-center border border-slate-200 rounded-lg" :class="textAlign === 'center' ? 'bg-slate-800 text-white border-slate-800' : 'bg-white text-slate-600 hover:bg-slate-100'"><span class="flex flex-col items-center"><span class="block w-4 h-0.5 bg-current mb-1"></span><span class="block w-2 h-0.5 bg-current"></span></span></button>
                                        <button @click="textAlign = 'right'; updateText()" class="flex-1 h-9 flex items-center justify-center border border-slate-200 rounded-lg" :class="textAlign === 'right' ? 'bg-slate-800 text-white border-slate-800' : 'bg-white text-slate-600 hover:bg-slate-100'"><span class="flex flex-col items-end w-4"><span class="block w-4 h-0.5 bg-current mb-1"></span><span class="block w-2 h-0.5 bg-current"></span></span></button>
                                    </div>
                                </div>

                                <!-- Sliders -->
                                <div class="space-y-3">
                                    <div>
                                        <div class="flex justify-between mb-1">
                                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Size</label>
                                            <span class="text-[10px] font-bold text-slate-700">{{ textFontSize }}</span>
                                        </div>
                                        <input type="range" v-model="textFontSize" min="10" max="200" @input="updateText" class="w-full accent-[#64b70c]" />
                                    </div>
                                    <div>
                                        <div class="flex justify-between mb-1">
                                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Spacing</label>
                                            <span class="text-[10px] font-bold text-slate-700">{{ letterSpacing }}</span>
                                        </div>
                                        <input type="range" v-model="letterSpacing" min="-100" max="800" @input="updateText" class="w-full accent-[#64b70c]" />
                                    </div>
                                    <div>
                                        <div class="flex justify-between mb-1">
                                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Rotation</label>
                                            <span class="text-[10px] font-bold text-slate-700">{{ textRotation }}°</span>
                                        </div>
                                        <input type="range" v-model="textRotation" min="0" max="360" @input="updateText" class="w-full accent-[#64b70c]" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Art/Upload Tab -->
                    <div v-if="activeTab === 'art'" class="animate-in fade-in slide-in-from-left-4 duration-300">
                        <h2 class="text-sm font-black uppercase tracking-widest text-slate-800 mb-4">Add Art</h2>
                        
                        <div class="border-2 border-dashed border-slate-300 rounded-2xl p-6 flex flex-col items-center justify-center text-center bg-slate-50 hover:bg-slate-100 transition cursor-pointer mb-6" @click="fileInput.click()">
                            <div class="h-10 w-10 bg-white rounded-full shadow-sm flex items-center justify-center mb-3 text-[#64b70c]">
                                <ImagePlus class="h-5 w-5" />
                            </div>
                            <h3 class="text-sm font-bold text-slate-800 mb-1">Upload Image</h3>
                            <p class="text-[10px] text-slate-500 uppercase tracking-widest">PNG, JPG</p>
                            <input ref="fileInput" type="file" accept="image/*" class="hidden" @change="uploadImage" />
                        </div>

                        <h2 class="text-sm font-black uppercase tracking-widest text-slate-800 mb-4">Clipart Library</h2>
                        
                        <!-- Categories Dropdown/Tabs -->
                        <div class="mb-4">
                            <select v-model="activeClipartCategory" class="w-full bg-white border border-slate-200 rounded-lg p-2 text-sm text-slate-800 font-bold focus:border-[#64b70c]">
                                <option v-for="cat in clipartCategories" :key="cat" :value="cat">{{ cat }}</option>
                            </select>
                        </div>

                        <div v-if="isLoadingClipart" class="flex justify-center p-8">
                            <span class="text-sm text-slate-400 font-bold animate-pulse">Loading vectors...</span>
                        </div>
                        <div v-else class="grid grid-cols-3 gap-2 overflow-y-auto max-h-[400px] pr-1">
                            <button v-for="(clipart, index) in activeCategoryItems" :key="index" @click="addClipartFromUrl(clipart.url)" class="aspect-square bg-slate-50 border border-slate-100 hover:border-[#64b70c] rounded-xl flex items-center justify-center transition p-3 relative group text-slate-600">
                                <img :src="clipart.url" class="w-full h-full object-contain pointer-events-none opacity-70 group-hover:opacity-100 transition" />
                                <div class="absolute inset-0 bg-slate-900/90 rounded-xl opacity-0 group-hover:opacity-100 flex items-center justify-center transition">
                                    <span class="text-[9px] font-bold text-white uppercase tracking-wider text-center px-1 truncate w-full">{{ clipart.name }}</span>
                                </div>
                            </button>
                        </div>
                    </div>

                    <!-- Shapes Tab -->
                    <div v-if="activeTab === 'shapes'" class="animate-in fade-in slide-in-from-left-4 duration-300">
                        <h2 class="text-sm font-black uppercase tracking-widest text-slate-800 mb-4">Add Shapes</h2>
                        <div class="grid grid-cols-2 gap-3 mb-5">
                            <button @click="addShape('rect')" class="flex flex-col items-center p-4 rounded-xl border-2 border-slate-100 hover:border-[#64b70c] bg-white transition">
                                <Square class="h-8 w-8 mb-2 text-slate-600" />
                                <span class="text-xs font-bold text-slate-600">Rectangle</span>
                            </button>
                            <button @click="addShape('circle')" class="flex flex-col items-center p-4 rounded-xl border-2 border-slate-100 hover:border-[#64b70c] bg-white transition">
                                <CircleIcon class="h-8 w-8 mb-2 text-slate-600" />
                                <span class="text-xs font-bold text-slate-600">Circle</span>
                            </button>
                            <button @click="addShape('triangle')" class="flex flex-col items-center p-4 rounded-xl border-2 border-slate-100 hover:border-[#64b70c] bg-white transition">
                                <TriangleIcon class="h-8 w-8 mb-2 text-slate-600" />
                                <span class="text-xs font-bold text-slate-600">Triangle</span>
                            </button>
                        </div>
                        <div v-if="activeObject && ['rect','circle','triangle'].includes(activeObject.type)" class="p-5 bg-slate-50 border border-slate-100 rounded-xl space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Shape Color</label>
                                <input v-model="textColor" @input="updateText" type="color" class="h-10 w-full cursor-pointer bg-white border border-slate-200 rounded-lg p-1" />
                            </div>
                        </div>
                    </div>

                </div>
            </aside>

            <!-- 3. CENTER CANVAS AREA (The CustomInk Masking Magic) -->
            <main class="flex-1 relative flex flex-col items-center justify-center p-8 bg-[#F3F4F6]">
                
                <!-- Remove Object Float Button -->
                <button v-if="activeObject" @click="removeSelected" class="absolute top-6 right-6 bg-rose-500 hover:bg-rose-600 text-white p-3 rounded-full shadow-lg z-30 transition hover:scale-105" title="Delete selected object">
                    <Trash2 class="h-5 w-5" />
                </button>

                <!-- The Product Frame -->
                <div class="relative w-[500px] h-[600px] max-h-full max-w-full overflow-hidden flex items-center justify-center">
                    
                    <!-- Exact Uploaded Product Variant Image -->
                    <img :src="currentMask" class="absolute inset-0 w-full h-full object-contain pointer-events-none z-10 drop-shadow-md" />

                    <!-- Printable Area Wrapper (The bounding box for the Fabric canvas) -->
                    <div id="canvas-wrapper" class="absolute z-20 flex items-center justify-center"
                         :style="{
                             top: printArea.top,
                             left: printArea.left,
                             width: printArea.width,
                             height: printArea.height
                         }">
                        <!-- The Fabric JS Canvas -->
                        <canvas ref="canvasEl" class="outline-none block w-full h-full"></canvas>
                    </div>
                </div>

                <!-- View Switcher (Front/Back) -->
                <div class="mt-8 flex items-center bg-white rounded-full shadow-md border border-slate-200 p-1 z-20">
                    <button @click="switchView('front')" class="px-8 py-2 rounded-full text-sm font-bold transition" :class="currentView === 'front' ? 'bg-[#1f6416] text-white shadow' : 'text-slate-600 hover:bg-slate-100'">Front View</button>
                    <button @click="switchView('back')" class="px-8 py-2 rounded-full text-sm font-bold transition" :class="currentView === 'back' ? 'bg-[#1f6416] text-white shadow' : 'text-slate-600 hover:bg-slate-100'">Back View</button>
                    <button v-if="currentVariant?.left_image" @click="switchView('left')" class="px-8 py-2 rounded-full text-sm font-bold transition" :class="currentView === 'left' ? 'bg-[#1f6416] text-white shadow' : 'text-slate-600 hover:bg-slate-100'">Left View</button>
                    <button v-if="currentVariant?.right_image" @click="switchView('right')" class="px-8 py-2 rounded-full text-sm font-bold transition" :class="currentView === 'right' ? 'bg-[#1f6416] text-white shadow' : 'text-slate-600 hover:bg-slate-100'">Right View</button>
                </div>

            </main>

            <!-- 4. RIGHT SIDEBAR (Order Details & Pricing) -->
            <aside class="w-[340px] bg-white/70 backdrop-blur-2xl border-l border-slate-200/50 flex flex-col shrink-0 z-20 shadow-[-4px_0_24px_rgba(0,0,0,0.02)] relative">
                <!-- Color Selection -->
                <div class="p-6 border-b border-slate-100">
                    <h2 class="text-lg font-black text-slate-800 mb-1">Product Color</h2>
                    <p class="text-xs text-slate-500 mb-4">Select the base color for your {{ activeProduct?.name }}</p>
                    
                    <div class="flex flex-wrap gap-3">
                        <button 
                            v-for="variant in availableVariants" :key="variant.hex"
                            @click="selectedColor = variant.hex"
                            class="w-10 h-10 rounded-full border border-slate-300 transition relative shadow-sm hover:scale-110 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#64b70c]"
                            :class="selectedColor === variant.hex ? 'ring-2 ring-offset-2 ring-[#64b70c] scale-110' : ''"
                            :style="{ backgroundColor: variant.hex }"
                            :title="variant.color_name"
                        >
                            <Check v-if="selectedColor === variant.hex" class="absolute inset-0 m-auto h-4 w-4" :class="(variant.hex === '#ffffff' || variant.hex === '#f4f6f8') ? 'text-slate-800' : 'text-white'" />
                        </button>
                    </div>
                </div>

                <!-- Quantities -->
                <div class="p-6 flex-1 overflow-y-auto bg-slate-50/50">
                    <h2 class="text-lg font-black text-slate-800 mb-1">Quantities & Sizes</h2>
                    <p class="text-xs text-slate-500 mb-6">Enter the amount needed for each size.</p>

                    <div class="space-y-3">
                        <div v-for="(qty, size) in sizes" :key="size" class="flex items-center justify-between bg-white p-3 rounded-xl border border-slate-200 shadow-sm">
                            <span class="font-bold text-slate-700 w-12">{{ size }}</span>
                            <div class="flex items-center gap-2">
                                <button @click="sizes[size] = Math.max(0, sizes[size] - 1)" class="w-8 h-8 rounded-full bg-slate-100 text-slate-600 font-bold hover:bg-slate-200 focus:outline-none">-</button>
                                <input v-model="sizes[size]" type="number" min="0" class="w-16 text-center font-bold text-slate-800 border-none bg-transparent focus:ring-0 p-0" />
                                <button @click="sizes[size]++" class="w-8 h-8 rounded-full bg-slate-100 text-slate-600 font-bold hover:bg-slate-200 focus:outline-none">+</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pricing & Action -->
                <div class="p-6 border-t border-slate-200/50 bg-white/50 backdrop-blur-md shadow-[0_-10px_30px_rgba(0,0,0,0.02)]">
                    <div class="flex items-end justify-between mb-4">
                        <div>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-widest">Est. Total</p>
                            <p class="text-2xl font-black text-slate-800">${{ totalPrice }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-slate-600">{{ totalQty }} Items</p>
                            <p class="text-[10px] text-[#64b70c] font-bold uppercase tracking-wider mt-1">{{ totalQty > 20 ? 'Bulk pricing applied!' : 'Add more to save' }}</p>
                        </div>
                    </div>

                    <button @click="saveDesign" :disabled="isSaving || totalQty === 0" class="w-full bg-gradient-to-r from-[#ff7b00] to-[#ff9500] hover:from-[#e66f00] hover:to-[#e68600] text-white font-black text-lg py-4 rounded-xl shadow-[0_8px_24px_rgba(255,123,0,0.3)] hover:shadow-[0_12px_28px_rgba(255,123,0,0.4)] hover:-translate-y-1 transition-all flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0 disabled:hover:shadow-none">
                        {{ isSaving ? 'Processing...' : 'Get Price & Buy' }}
                        <ChevronRight v-if="!isSaving" class="h-6 w-6" />
                    </button>
                    <p v-if="totalQty === 0" class="text-center text-xs text-rose-500 font-bold mt-3">Please enter at least 1 quantity.</p>
                </div>
            </aside>
        </div>
    </div>
</template>
