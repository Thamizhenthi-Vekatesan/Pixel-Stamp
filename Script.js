
const svgRoot=document.getElementById('svgRoot')
const contentGroup=document.getElementById('contentGroup')
const defs=document.getElementById('defs')
const layersEl=document.getElementById('layers')
const templatesModal=document.getElementById('templatesModal')
const iconsModal=document.getElementById('iconsModal')
const paymentModal=document.getElementById('paymentModal')
const successModal = document.getElementById('successModal')
const gridGroup = document.getElementById('gridGroup')
let state={elements:[],selected:null}
let undoStack=[],redoStack=[]
let showGrid = false
let gridSize = 10
const currentUnit = 'cm'
const DPI = 132
let zoomLevel = 1
const padding = 10
let fullSize = 520
let fullMinX = 0
let fullMinY = 0
let viewOffsetX = 0
let viewOffsetY = 0
let dragging = false
let attaching = false
let startX, startY, startMouseX, startMouseY
let pendingDownload = null
const ICON_CATEGORIES = {
  Social: ['facebook-fill','whatsapp-fill', 'twitter-fill', 'instagram-fill', 'linkedin-fill', 'youtube-fill', 'github-fill'],
  Shapes: ['star-fill','vip-diamond-fill','triangle-fill','pentagon-fill','hexagon-fill','hexagon-fill','octagon-fill','square-fill','rectangle-fill','focus-fill','focus-3-fill','magic-fill','heart-fill','safari-fill','surgical-mask-fill','circle-fill','star-smile-fill'],
  Animals: ['bear-smile-fill', 'evernote-fill', 'dog-fill', 'cat-fill', 'bug-fill', 'fish-fill', 'rabbit-fill', 'ant-fill', 'bee-fill', 'butterfly-fill', 'horse-fill', 'shark-fill', 'spider-fill'],
  Birds: ['dove-fill','yuque-fill','bluesky-fill', 'penguin-fill', 'bird-fill', 'bird-line']
}
function updateViewBox() {
  const viewSize = fullSize / zoomLevel
  const viewX = (fullSize / 2) - viewSize / 2 + fullMinX + viewOffsetX
  const viewY = (fullSize / 2) - viewSize / 2 + fullMinY + viewOffsetY
  svgRoot.setAttribute('viewBox', `${viewX} ${viewY} ${viewSize} ${viewSize}`)
  renderRulers()
}
function unitToPx(value, unit) {
  switch (unit.toLowerCase()) {
    case 'mm': return value * DPI / 25.4
    case 'cm': return value * DPI / 2.54
    default: return value
  }
}
function pxToUnit(px, unit) {
  switch (unit.toLowerCase()) {
    case 'mm': return px * 25.4 / DPI
    case 'cm': return px * 2.54 / DPI
    default: return px
  }
}



const TEMPLATES = [
  

// { id: 1, image: 'https://d64gsuwffb70l.cloudfront.net/68ef58aa58a8925baa86edfc_1760516338355_17dd6ba9.webp', title: 'Corporate Seal', category: 'Business' },
//         { id: 2, image: 'https://d64gsuwffb70l.cloudfront.net/68ef58aa58a8925baa86edfc_1760516340346_cc0b8f65.webp', title: 'Company Stamp', category: 'Business' },
//         { id: 3, image: 'https://d64gsuwffb70l.cloudfront.net/68ef58aa58a8925baa86edfc_1760516342040_4f76c4f3.webp', title: 'Business Badge', category: 'Business' },
//         { id: 4, image: 'https://d64gsuwffb70l.cloudfront.net/68ef58aa58a8925baa86edfc_1760516343970_b2e12aa3.webp', title: 'Official Seal', category: 'Business' },
//         { id: 5, image: 'https://d64gsuwffb70l.cloudfront.net/68ef58aa58a8925baa86edfc_1760516344877_a078967d.webp', title: 'Medical Stamp', category: 'Medical' },
//         { id: 6, image: 'https://d64gsuwffb70l.cloudfront.net/68ef58aa58a8925baa86edfc_1760516346717_159c8911.webp', title: 'Healthcare Seal', category: 'Medical' },
//         { id: 7, image: 'https://d64gsuwffb70l.cloudfront.net/68ef58aa58a8925baa86edfc_1760516348424_797aa4ec.webp', title: 'Clinic Badge', category: 'Medical' },
//         { id: 8, image: 'https://d64gsuwffb70l.cloudfront.net/68ef58aa58a8925baa86edfc_1760516350736_33bf6d6f.webp', title: 'Notary Stamp', category: 'Legal' },
//         { id: 9, image: 'https://d64gsuwffb70l.cloudfront.net/68ef58aa58a8925baa86edfc_1760516352475_3c49f965.webp', title: 'Justice Seal', category: 'Legal' },
//         { id: 10, image: 'https://d64gsuwffb70l.cloudfront.net/68ef58aa58a8925baa86edfc_1760516354204_bd949231.webp', title: 'Legal Badge', category: 'Legal' },
//         { id: 11, image: 'https://d64gsuwffb70l.cloudfront.net/68ef58aa58a8925baa86edfc_1760516354905_e673c833.webp', title: 'Wedding Stamp', category: 'Personal' },
//         { id: 12, image: 'https://d64gsuwffb70l.cloudfront.net/68ef58aa58a8925baa86edfc_1760516356728_3ff7d88d.webp', title: 'Love Seal', category: 'Personal' },

  {
  name: 'Round',
  icon: '🖨️',
  setup: () => {
    
    const groupId = uid('group');
    
    // Outer ring
    const outerRingId = uid('ring');
    state.elements.push({
      type: 'ring',
      id: outerRingId,
      groupId,
      radius: unitToPx(4, 'cm'),
      strokeWidth: 3,
      stroke: '#000000',
      fill: 'none',
      cx: 260,
      cy: 260,
      visible: true
    });

    // Inner ring
    const innerRingId = uid('ring');
    state.elements.push({
      type: 'ring',
      id: innerRingId,
      groupId,
      radius: unitToPx(3.8, 'cm'),
      strokeWidth: 2,
      stroke: '#000000',
      fill: 'none',
      cx: 260,
      cy: 260,
      visible: true
    });

    // Middle ring
    const middleRingId = uid('ring');
    state.elements.push({
      type: 'ring',
      id: middleRingId,
      groupId,
      radius: unitToPx(2.8, 'cm'),
      strokeWidth: 2,
      stroke: '#000000',
      fill: 'none',
      cx: 260,
      cy: 260,
      visible: true
    });

    // Top curved text (Arabic)
    const pathId1 = uid('path');
    const tcId1 = uid('tc');
    state.elements.push({
      type: 'textonpath',
      id: tcId1,
      groupId,
      text: 'ختم البكسل - دبي',
      fontFamily: 'Arial',
      fontSize: 20,
      radius: unitToPx(3.4, 'cm'),
      pathId: pathId1,
      side: 'top',
      letterSpacing: 0,
      color: '#000000',
      stroke: 'none',
      strokeWidth: 0,
      bold: true,
      italic: false,
      rotation: 0,
      cx: 260,
      cy: 260,
      align: 'center',
      transform: 'none',
      decoration: 'none',
      offset: 0,
      visible: true
    });

    // Bottom curved text (English)
    const pathId2 = uid('path');
    const tcId2 = uid('tc');
    state.elements.push({
      type: 'textonpath',
      id: tcId2,
      groupId,
      text: 'PIXEL STAMP - DUBAI',
      fontFamily: 'Arial',
      fontSize: 20,
      radius: unitToPx(3.4, 'cm'),
      pathId: pathId2,
      side: 'bottom',
      letterSpacing: 0,
      color: '#000000',
      stroke: 'none',
      strokeWidth: 0,
      bold: true,
      italic: false,
      rotation: 0,
      cx: 260,
      cy: 260,
      align: 'center',
      transform: 'none',
      decoration: 'none',
      offset: 0,
      visible: true
    });

    // Center text - License number
    const textId1 = uid('text');
    state.elements.push({
      type: 'text',
      id: textId1,
      groupId,
      text: 'Lic. No. 010101010',
      fontFamily: 'Arial',
      fontSize: 18,
      color: '#000000',
      bold: true,
      italic: false,
      x: 260,
      y: 245,
      align: 'center',
      visible: true
    });

    // Center text - Location
    const textId2 = uid('text');
    state.elements.push({
      type: 'text',
      id: textId2,
      groupId,
      text: 'Abu Dhabi - UAE',
      fontFamily: 'Arial',
      fontSize: 18,
      color: '#000000',
      bold: true,
      italic: false,
      x: 260,
      y: 275,
      align: 'center',
      visible: true
    });

    // Left star
    const starId1 = uid('star');
    state.elements.push({
      type: 'text',
      id: starId1,
      groupId,
      text: '★',
      fontFamily: 'Arial',
      fontSize: 20,
      color: '#000000',
      bold: false,
      italic: false,
      x: 150,
      y: 265,
      align: 'center',
      visible: true
    });

    // Right star
    const starId2 = uid('star');
    state.elements.push({
      type: 'text',
      id: starId2,
      groupId,
      text: '★',
      fontFamily: 'Arial',
      fontSize: 20,
      color: '#000000',
      bold: false,
      italic: false,
      x: 370,
      y: 265,
      align: 'center',
      visible: true
    });

    // Select group for editing
    selectGroup(groupId);
    render();
  }
},
  {
  name: 'Oval Stamp',
  icon: '🥚',
  setup: () => {
    
    const groupId = uid('group');
    // Outer oval ring
    const outerOvalId = uid('oval');
    state.elements.push({
      type: 'ellipse',
      id: outerOvalId,
      groupId,
      rx: unitToPx(3.9, 'cm'),
      ry: unitToPx(2.3, 'cm'),
      strokeWidth: 3,
      stroke: '#1e3a8a',
      fill: 'none',
      cx: 260,
      cy: 260,
      visible: true
    });

    // // Second oval ring
    // const secondOvalId = uid('oval');
    // state.elements.push({
    //   type: 'ellipse',
    //   id: secondOvalId,
    //   groupId,
    //   rx: unitToPx(4.1, 'cm'),
    //   ry: unitToPx(2.85, 'cm'),
    //   strokeWidth: 2,
    //   stroke: '#1e3a8a',
    //   fill: 'none',
    //   cx: 260,
    //   cy: 260,
    //   visible: true
    // });

    // Inner oval ring
    const innerOvalId = uid('oval');
    state.elements.push({
      type: 'ellipse',
      id: innerOvalId,
      groupId,
      rx: unitToPx(3.1, 'cm'),
      ry: unitToPx(1.11, 'cm'),
      strokeWidth: 2,
      stroke: '#1e3a8a',
      fill: 'none',
      cx: 260,
      cy: 260,
      visible: true
    });

    // Top curved text (Arabic)
    const pathId1 = uid('path');
    const tcId1 = uid('tc');
    state.elements.push({
      type: 'textonpath',
      id: tcId1,
      groupId,
      text: 'مطعم ذا ريل فودز بروجكت ذ.م.م',
      fontFamily: 'Arial',
      fontSize: 20,
      radius: unitToPx(3.9, 'cm'),
      pathId: pathId1,
      side: 'top',
      letterSpacing: 0,
      color: '#1e3a8a',
      stroke: 'none',
      strokeWidth: 0,
      bold: true,
      italic: false,
      rotation: 0,
      cx: 260,
      cy: 260,
      align: 'center',
      transform: 'none',
      decoration: 'none',
      offset: 0,
      visible: true
    });

    // Bottom curved text (English)
    const pathId2 = uid('path');
    const tcId2 = uid('tc');
    state.elements.push({
      type: 'textonpath',
      id: tcId2,
      groupId,
      text: 'PIXEL STAMP -  DUBAI',
      fontFamily: 'Arial',
      fontSize: 18,
      radius: unitToPx(4.5, 'cm'),
      pathId: pathId2,
      side: 'bottom',
      letterSpacing: 0,
      color: '#1e3a8a',
      stroke: 'none',
      strokeWidth: 0,
      bold: true,
      italic: false,
      rotation: 0,
      cx: 300,
      cy: 260,
      align: 'center',
      transform: 'none',
      decoration: 'none',
      offset: 0,
      visible: true
    });

    // Center text - License number
    const textId1 = uid('text');
    state.elements.push({
      type: 'text',
      id: textId1,
      groupId,
      text: 'Lic.No.15666559',
      fontFamily: 'Arial',
      fontSize: 22,
      color: '#1e3a8a',
      bold: true,
      italic: false,
      x: 260,
      y: 245,
      align: 'center',
      visible: true
    });

    // Center text - Location
    const textId2 = uid('text');
    state.elements.push({
      type: 'text',
      id: textId2,
      groupId,
      text: 'Dubai - U.A.E',
      fontFamily: 'Arial',
      fontSize: 22,
      color: '#1e3a8a',
      bold: true,
      italic: false,
      x: 260,
      y: 275,
      align: 'center',
      visible: true
    });

    // Left star
    const starId1 = uid('star');
    state.elements.push({
      type: 'text',
      id: starId1,
      groupId,
      text: '★',
      fontFamily: 'Arial',
      fontSize: 18,
      color: '#1e3a8a',
      bold: false,
      italic: false,
      x: 120,
      y: 265,
      align: 'center',
      visible: true
    });

    // Right star
    const starId2 = uid('star');
    state.elements.push({
      type: 'text',
      id: starId2,
      groupId,
      text: '★',
      fontFamily: 'Arial',
      fontSize: 18,
      color: '#1e3a8a',
      bold: false,
      italic: false,
      x: 400,
      y: 265,
      align: 'center',
      visible: true
    });

    // Select group for editing
    selectGroup(groupId);
    render();
  }
},

  {
    name: 'Oval-2 Seal',
    icon: '🥚',
    setup: () => {
      const groupId = uid('group');
      const ellipseId = uid('ellipse');
      state.elements.push({
        type: 'ellipse',
        id: ellipseId,
        groupId,
        rx: unitToPx(4, 'cm'),
        ry: unitToPx(3, 'cm'),
        strokeWidth: 2,
        stroke: '#dc2626',
        fill: 'none',
        cx: 260,
        cy: 260,
        visible: true
      });
       // Second oval ring
    const secondOvalId = uid('oval');
    state.elements.push({
      type: 'ellipse',
      id: secondOvalId,
      groupId,
      rx: unitToPx(3.1, 'cm'),
      ry: unitToPx(1.85, 'cm'),
      strokeWidth: 2,
      stroke: '#dc2626',
      fill: 'none',
      cx: 260,
      cy: 260,
      visible: true
    });


      const tcId = uid('tc');
      state.elements.push({
        type: 'textline',
        id: tcId,
        groupId,
        text: 'ELLIPSE STAMP',
        fontFamily: 'Arial',
        cx: 260,
        cy: 260,
        fontSize: 20,
        letterSpacing: 1,
        color: '#dc2626',
        stroke: 'none',
        strokeWidth: 0,
        bold: true,
        italic: false,
        rotation: 0,
        lineHeight: 1.2,
        align: 'center',
        transform: 'none',
        decoration: 'none',
        visible: true
      });

      selectGroup(groupId);
      render();
    }
  },
  

  {
    name: 'Rectangle',
    icon: '⏹️',
    setup: () => {
      const groupId = uid('group');
      const rectId = uid('rect');
      const size = unitToPx(4, 'cm');
      state.elements.push({
        type: 'rect',
        id: rectId,
        groupId,
        width: size,
        height: size,
        rx: 20,
        ry: 20,
        strokeWidth: 2,
        stroke: '#2563eb',
        fill: 'none',
        cx: 260,
        cy: 260,
        visible: true
      });

      const tlId = uid('tl');
      state.elements.push({
        type: 'textline',
        id: tlId,
        groupId,
        text: 'ROUNDED',
        fontFamily: 'Arial',
        cx: 260,
        cy: 260,
        fontSize: 24,
        letterSpacing: 0,
        color: '#2563eb',
        stroke: 'none',
        strokeWidth: 0,
        bold: true,
        italic: false,
        rotation: 0,
        lineHeight: 1.2,
        align: 'center',
        transform: 'none',
        decoration: 'none',
        visible: true
      });

      selectGroup(groupId);
      render();
    }
  },

  {
    name: 'Rectangle Stamp',
    icon: '▭',
    setup: () => {
      const groupId = uid('group');
      const rectId = uid('rect');
      const w = unitToPx(5, 'cm');
      const h = unitToPx(3, 'cm');
      state.elements.push({
        type: 'rect',
        id: rectId,
        groupId,
        width: w,
        height: h,
        rx: 0,
        ry: 0,
        strokeWidth: 2,
        stroke: '#7c3aed',
        fill: 'none',
        cx: 260,
        cy: 260,
        visible: true
      });

      const tlId = uid('tl');
      state.elements.push({
        type: 'textline',
        id: tlId,
        groupId,
        text: 'RECTANGLE',
        fontFamily: 'Arial',
        cx: 260,
        cy: 250,
        fontSize: 18,
        letterSpacing: 0,
        color: '#7c3aed',
        stroke: 'none',
        strokeWidth: 0,
        bold: false,
        italic: false,
        rotation: 0,
        lineHeight: 1.2,
        align: 'center',
        transform: 'none',
        decoration: 'none',
        visible: true
      });

      const tl2Id = uid('tl2');
      state.elements.push({
        type: 'textline',
        id: tl2Id,
        groupId,
        text: 'CERTIFIED',
        fontFamily: 'Arial',
        cx: 260,
        cy: 270,
        fontSize: 16,
        letterSpacing: 0,
        color: '#7c3aed',
        stroke: 'none',
        strokeWidth: 0,
        bold: true,
        italic: false,
        rotation: 0,
        lineHeight: 1.2,
        align: 'center',
        transform: 'none',
        decoration: 'none',
        visible: true
      });

      selectGroup(groupId);
      render();
    }
  },

  {
    name: 'Square Badge',
    icon: '▪️',
    setup: () => {
      const groupId = uid('group');
      const size = unitToPx(4, 'cm');
      const rectId = uid('rect');
      state.elements.push({
        type: 'rect',
        id: rectId,
        groupId,
        width: size,
        height: size,
        rx: 0,
        ry: 0,
        strokeWidth: 3,
        stroke: '#f59e0b',
        fill: 'none',
        cx: 260,
        cy: 260,
        visible: true
      });

      const tlId = uid('tl');
      state.elements.push({
        type: 'textline',
        id: tlId,
        groupId,
        text: 'SQUARE',
        fontFamily: 'Arial',
        cx: 260,
        cy: 260,
        fontSize: 28,
        letterSpacing: 0,
        color: '#f59e0b',
        stroke: 'none',
        strokeWidth: 0,
        bold: true,
        italic: false,
        rotation: 0,
        lineHeight: 1.2,
        align: 'center',
        transform: 'none',
        decoration: 'none',
        visible: true
      });

      selectGroup(groupId);
      render();
    }
  },

  {
    name: 'Premium Circle',
    icon: '⭐',
    setup: () => {
      const groupId = uid('group');
      const ringId = uid('ring');
      state.elements.push({
        type: 'ring',
        id: ringId,
        groupId,
        radius: unitToPx(4, 'cm'),
        strokeWidth: 2,
        stroke: '#eab308',
        fill: 'none',
        cx: 260,
        cy: 260,
        visible: true
      });

      const pathId = uid('path');
      const tcId = uid('tc');
      state.elements.push({
        type: 'textonpath',
        id: tcId,
        groupId,
        text: 'PREMIUM QUALITY',
        fontFamily: 'Arial',
        fontSize: 16,
        radius: unitToPx(3.5, 'cm'),
        pathId,
        side: 'top',
        letterSpacing: 0,
        Markt: '#eab308',
        stroke: 'none',
        strokeWidth: 0,
        bold: true,
        italic: false,
        rotation: 0,
        cx: 260,
        cy: 260,
        align: 'center',
        transform: 'none',
        decoration: 'none',
        offset: 24,
        visible: true
      });

      selectGroup(groupId);
      render();
    }
  },
  {
  name: 'PAID Stamp',
  icon: '🟥',
  setup: () => {
    const groupId = uid('group');

    // Outer rectangle border
    const rectId = uid('rect');
    const w = unitToPx(5.5, 'cm');
    const h = unitToPx(2.8, 'cm');
    state.elements.push({
      type: 'rect',
      id: rectId,
      groupId,
      width: w,
      height: h,
      rx: 8,
      ry: 8,
      strokeWidth: 3,
      stroke: '#FF0000',
      fill: 'none',
      cx: 260,
      cy: 260,
      visible: true
    });

    // Main "PAID" text
    const textId = uid('tl');
    state.elements.push({
      type: 'textline',
      id: textId,
      groupId,
      text: 'PAID',
      fontFamily: 'Arial Black, Arial, sans-serif',
      cx: 260,
      cy: 260,
      fontSize: 72,
      letterSpacing: 2,
      color: '#FF0000',
      stroke: 'none',
      strokeWidth: 0,
      bold: true,
      italic: false,
      rotation: 0,
      lineHeight: 1,
      align: 'center',
      transform: 'none',
      decoration: 'none',
      visible: true
    });

    // Select group and render
    selectGroup(groupId);
    render();
  }
},
{
  name: 'RECEIVED Stamp',
  icon: '📨',
  setup: () => {
    const groupId = uid('group');

    // Outer rectangle border (full stamp)
    const outerRectId = uid('rect');
    const w = unitToPx(7.5, 'cm');
    const h = unitToPx(5.5, 'cm');
    state.elements.push({
      type: 'rect',
      id: outerRectId,
      groupId,
      width: w,
      height: h,
      rx: 0,
      ry: 0,
      strokeWidth: 3,
      stroke: '#0000FF',
      fill: 'none',
      cx: 260,
      cy: 260,
      visible: true
    });

    // Top text: RECEIVED
    const receivedId = uid('tl');
    state.elements.push({
      type: 'textline',
      id: receivedId,
      groupId,
      text: 'RECEIVED',
      fontFamily: 'Arial Black, Arial, sans-serif',
      cx: 260,
      cy: 200,
      fontSize: 48,
      letterSpacing: 3,
      color: '#0000FF',
      stroke: 'none',
      strokeWidth: 0,
      bold: true,
      italic: false,
      rotation: 0,
      lineHeight: 1,
      align: 'center',
      transform: 'none',
      decoration: 'none',
      visible: true
    });

    // Bottom text: COMPLETE RELIABLE
    const bottomTextId = uid('tl');
    state.elements.push({
      type: 'textline',
      id: bottomTextId,
      groupId,
      text: 'COMPLETE RELIABLE',
      fontFamily: 'Arial Black, Arial, sans-serif',
      cx: 260,
      cy: 320,
      fontSize: 32,
      letterSpacing: 2,
      color: '#0000FF',
      stroke: 'none',
      strokeWidth: 0,
      bold: true,
      italic: false,
      rotation: 0,
      lineHeight: 1,
      align: 'center',
      transform: 'none',
      decoration: 'none',
      visible: true
    });

    // Date box (inner rectangle)
    const dateBoxId = uid('rect');
    const boxW = unitToPx(4.8, 'cm');
    const boxH = unitToPx(1.2, 'cm');
    state.elements.push({
      type: 'rect',
      id: dateBoxId,
      groupId,
      width: boxW,
      height: boxH,
      rx: 0,
      ry: 0,
      strokeWidth: 2,
      stroke: '#CCCCCC',
      strokeDasharray: '5,5',  // Dashed line
      fill: 'none',
      cx: 260,
      cy: 260,
      visible: true
    });

    // Date text: 09 MAY 2023
    const dateTextId = uid('tl');
    state.elements.push({
      type: 'textline',
      id: dateTextId,
      groupId,
      text: '09 MAY 2023',
      fontFamily: 'Arial Black, Arial, sans-serif',
      cx: 260,
      cy: 260,
      fontSize: 28,
      letterSpacing: 1.5,
      color: '#FF0000',
      stroke: 'none',
      strokeWidth: 0,
      bold: true,
      italic: false,
      rotation: 0,
      lineHeight: 1,
      align: 'center',
      transform: 'none',
      decoration: 'none',
      visible: true
    });

    // Select group and render
    selectGroup(groupId);
    render();
  }
},
{
  name: 'Signature Stamp',
  icon: '✍️',
  setup: () => {
    const groupId = uid('group');

    // Outer dashed rectangle (red)
    const rectId = uid('rect');
    const w = unitToPx(8.5, 'cm');
    const h = unitToPx(3.2, 'cm');
    state.elements.push({
      type: 'rect',
      id: rectId,
      groupId,
      width: w,
      height: h,
      rx: 0,
      ry: 0,
      strokeWidth: 2,
      stroke: '#FF0000',
      strokeDasharray: '6,4',  // Dashed line: 6px dash, 4px gap
      fill: 'none',
      cx: 260,
      cy: 260,
      visible: true
    });

    // Handwritten-style signature text
    const sigId = uid('tl');
    state.elements.push({
      type: 'textline',
      id: sigId,
      groupId,
      text: 'J. Smith',
      fontFamily: '"Brush Script MT", "Lucida Handwriting", cursive',
      cx: 260,
      cy: 260,
      fontSize: 48,
      letterSpacing: -0.5,
      color: '#000080',  // Navy blue
      stroke: 'none',
      strokeWidth: 0,
      bold: false,
      italic: true,
      rotation: 0,
      lineHeight: 1,
      align: 'center',
      transform: 'none',
      decoration: 'none',
      visible: true
    });

    // Optional: Add a thin underline (simulating pen stroke)
    const lineId = uid('line');
    state.elements.push({
      type: 'line',
      id: lineId,
      groupId,
      x1: 180,
      y1: 275,
      x2: 340,
      y2: 275,
      strokeWidth: 1.5,
      stroke: '#000080',
      visible: true
    });

    // Select group and render
    selectGroup(groupId);
    render();
  }
},


];

// Generate unique ID
function uid(prefix = 'el') {
  return `${prefix}-${Math.random().toString(36).substr(2, 9)}`;
}

// Select group for editing (your editor must support this)
function selectGroup(groupId) {
  state.selectedGroup = groupId;
  // Trigger UI update if needed
}
//.......................................................................................
function saveState(){
  if (state.elements.length > 0 || state.selected !== null) {
    undoStack.push(JSON.stringify(state))
    redoStack=[]
  }
}
function undo(){
  if(undoStack.length){
    redoStack.push(JSON.stringify(state))
    state=JSON.parse(undoStack.pop())
    if (!state.elements) state.elements = []
    render()
  }
}
function redo(){
  if(redoStack.length){
    undoStack.push(JSON.stringify(state))
    state=JSON.parse(redoStack.pop())
    if (!state.elements) state.elements = []
    render()
  }
}
function uid(prefix='id'){
  return prefix+Math.random().toString(36).slice(2,9)
}
function newStamp(){
  saveState()
  state.elements=[]
  state.selected=null
  contentGroup.innerHTML=''
  defs.innerHTML=''
  render()
}
function getSizeInput(title, fields) {
  return new Promise(resolve => {
    const modal = document.getElementById('sizeModal')
    document.getElementById('sizeModalTitle').textContent = title
    const inputsDiv = document.getElementById('sizeInputs')
    inputsDiv.innerHTML = ''
    fields.forEach(field => {
      const div = document.createElement('div')
      const label = document.createElement('label')
      label.textContent = field.label + ` (cm)`
      const input = document.createElement('input')
      input.type = 'number'
      input.id = field.id
      input.step = '0.1'
      input.min = '1'
      input.max = '10'
      input.value = '5'
      div.appendChild(label)
      div.appendChild(input)
      inputsDiv.appendChild(div)
    })
    modal.classList.add('show')
    const close = () => modal.classList.remove('show')
    document.getElementById('closeSizeModal').onclick = () => { close(); resolve(null) }
    document.getElementById('cancelSize').onclick = () => { close(); resolve(null) }
    document.getElementById('confirmSize').onclick = () => {
      const unit = 'cm'
      const sizes = {}
      let valid = true
      fields.forEach(field => {
        const val = parseFloat(document.getElementById(field.id).value)
        if (isNaN(val) || val <= 0) valid = false
        sizes[field.id] = unitToPx(val, unit)
      })
      close()
      if (!valid) resolve(null)
      resolve(fields.length === 1 ? sizes[fields[0].id] : sizes)
    }
  })
}
function addRing(){
  saveState()
  const id=uid('ring')
  const ring={type:'ring',id,radius:unitToPx(4, 'cm'),strokeWidth:2,stroke:'#000',fill:'none',cx:260,cy:260,visible:true}
  state.elements.push(ring)
  render()
  selectById(id)
}
function addEllipse(){
  saveState()
  const id=uid('ellipse')
  const ellipse={type:'ellipse',id,rx:unitToPx(4, 'cm'),ry:unitToPx(2, 'cm'),strokeWidth:2,stroke:'#000',fill:'none',cx:260,cy:260,visible:true}
  state.elements.push(ellipse)
  render()
  selectById(id)
}
function addRectangle(){
  saveState()
  const id=uid('rect')
  const rect={type:'rect',id,width:unitToPx(4, 'cm'),height:unitToPx(2, 'cm'),strokeWidth:2,stroke:'#000',fill:'none',cx:260,cy:260,visible:true}
  state.elements.push(rect)
  render()
  selectById(id)
}
function addSquare(){
  saveState()
  const id=uid('square')
  const square={type:'square',id,side:unitToPx(4, 'cm'),strokeWidth:2,stroke:'#000',fill:'none',cx:260,cy:260,visible:true}
  state.elements.push(square)
  render()
  selectById(id)
}
function addOctagon(){
  saveState()
  const id=uid('octagon')
  const octagon={type:'octagon',id,radius:unitToPx(4, 'cm'),strokeWidth:2,stroke:'#000',fill:'none',cx:260,cy:260,visible:true}
  state.elements.push(octagon)
  render()
  selectById(id)
}
function addTextOnPath(){
  saveState()
  const id=uid('tp')
  const pathId=uid('path')
  let shapeId = null
  let radius = unitToPx(3.8, 'cm')
  let cx = 260, cy = 260
  let rotation = 0
  if (state.selected) {
    const selEl = state.elements.find(x => x.id === state.selected)
    if (['ring', 'ellipse', 'rect', 'square', 'octagon'].includes(selEl.type)) {
      shapeId = state.selected
      cx = selEl.cx
      cy = selEl.cy
      rotation = selEl.rotation || 0
      if (selEl.type === 'textonpath') {
        radius = selEl.radius
      }
    }
  }
  const el={type:'textonpath',id,text:'Circular Text',fontFamily:'Arial',fontSize:20,radius,pathId,side:'top',letterSpacing:0,color:'#000',stroke:'none',strokeWidth:0,bold:false,italic:false,rotation,cx,cy,align:'center',transform:'none',decoration:'none',shapeId,offset:0,visible:true}
  state.elements.push(el)
  render()
  selectById(id)
}
function addTextLine(){
  saveState()
  const id=uid('tl')
  const el={type:'textline',id,text:'Sample Text',fontFamily:'Arial',cx:260,cy:260,fontSize:28,letterSpacing:0,color:'#000',stroke:'none',strokeWidth:0,bold:false,italic:false,rotation:0,lineHeight:1.2,align:'center',transform:'none',decoration:'none',visible:true}
  state.elements.push(el)
  render()
  selectById(id)
}
function addIcon(iconClass) {
  saveState()
  const id = uid('icon')
  const el = {type: 'icon', id, iconClass, cx: 260, cy: 260, fontSize: 20, color: '#000000', rotation: 0, visible: true}
  state.elements.push(el)
  render()
  selectById(id)
}
function uploadFile(file){
  saveState()
  const reader=new FileReader()
  if (file.type === 'image/svg+xml') {
    reader.readAsText(file)
  } else {
    reader.readAsDataURL(file)
  }
  reader.onload=e=>{
    const data=e.target.result
    if(file.type==='image/svg+xml'){
      const parser = new DOMParser()
      const svgDoc = parser.parseFromString(data, 'image/svg+xml')
      const svgEl = svgDoc.documentElement
      let width = parseFloat(svgEl.getAttribute('width'))
      let height = parseFloat(svgEl.getAttribute('height'))
      if (isNaN(width) || isNaN(height)) {
        const viewBox = svgEl.getAttribute('viewBox')
        if (viewBox) {
          const [, , vbW, vbH] = viewBox.split(/\s+/).map(Number)
          width = vbW
          height = vbH
        } else {
          width = 240
          height = 240
        }
      }
      const maxSize = 400
      if (width > maxSize || height > maxSize) {
        const scale = maxSize / Math.max(width, height)
        width *= scale
        height *= scale
      }
      const wrapperId=uid('svgwrap')
      const node={type:'embedsvg',id:wrapperId,svgString:data,cx:260,cy:260,width,height,scale:1,visible:true}
      state.elements.push(node)
      render()
      selectById(wrapperId)
    } else {
      const img = new Image()
      img.src = data
      img.onload = () => {
        let width = img.naturalWidth
        let height = img.naturalHeight
        const maxSize = 400
        if (width > maxSize || height > maxSize) {
          const scale = maxSize / Math.max(width, height)
          width *= scale
          height *= scale
        }
        const id=uid('img')
        const node={type:'image',id,href:data,cx:260,cy:260,width,height,visible:true}
        state.elements.push(node)
        render()
        selectById(id)
      }
    }
  }
}
function calculateOctagonPoints(cx, cy, radius) {
  const sides = 8
  const angle = 2 * Math.PI / sides
  let points = []
  for (let i = 0; i < sides; i++) {
    const x = cx + radius * Math.cos(i * angle - Math.PI / 8)
    const y = cy + radius * Math.sin(i * angle - Math.PI / 8)
    points.push(x + ',' + y)
  }
  return points.join(' ')
}
function generatePathD(shape, side) {
  let d = '';
  const {cx, cy} = shape;
  if (shape.type === 'ring') {
    const r = shape.radius;
    if (side === 'top') {
      d = `M ${cx - r} ${cy} a ${r} ${r} 0 0 0 ${2 * r} 0`;
    } else {
      d = `M ${cx - r} ${cy} a ${r} ${r} 0 0 1 ${2 * r} 0`;
    }
  } else if (shape.type === 'ellipse') {
    const {rx, ry} = shape;
    if (side === 'top') {
      d = `M ${cx - rx} ${cy} A ${rx} ${ry} 0 0 0 ${cx + rx} ${cy}`;
    } else {
      d = `M ${cx - rx} ${cy} A ${rx} ${ry} 0 0 1 ${cx + rx} ${cy}`;
    }
  } else if (shape.type === 'rect' || shape.type === 'square') {
    const width = shape.width || shape.side;
    const height = shape.height || shape.side;
    const x = cx - width / 2;
    const y = cy - height / 2;
    if (side === 'top') {
      d = `M ${x} ${y} H ${x + width}`;
    } else {
      d = `M ${x} ${y + height} H ${x + width}`;
    }
    
  } else if (shape.type === 'octagon') {

    const pointsStr = calculateOctagonPoints(cx, cy, shape.radius);
    const points = pointsStr.split(' ').map(p => p.split(',').map(Number));
    let pathPoints = points;
    if (side === 'bottom') {
      pathPoints = [points[0], ...points.slice(1).reverse()];
    }
    d = `M ${pathPoints[0][0]} ${pathPoints[0][1]}` + pathPoints.slice(1).map(p => ` L ${p[0]} ${p[1]}`).join('') + ` Z`;
  } else if (shape.type === 'parallelogram') {
    const skew = 80;
    const points = [
      [cx - shape.base / 2, cy + shape.height / 2],
      [cx - shape.base / 2 + skew, cy - shape.height / 2],
      [cx + shape.base / 2 + skew, cy - shape.height / 2],
      [cx + shape.base / 2, cy + shape.height / 2]
    ];
    let pathPoints = points;
    if (side === 'bottom') {
      pathPoints = [points[0], ...points.slice(1).reverse()];
    }
    d = `M ${pathPoints[0][0]} ${pathPoints[0][1]}` + pathPoints.slice(1).map(p => ` L ${p[0]} ${p[1]}`).join('') + ` Z`;
  }
  return d;
}
function renderGrid() {
  gridGroup.innerHTML = ''
  if (!showGrid) return
  const minX = fullMinX
  const minY = fullMinY
  const maxX = minX + fullSize
  const maxY = minY + fullSize
  let startX = Math.ceil(minX / gridSize) * gridSize
  let startY = Math.ceil(minY / gridSize) * gridSize
  for (let x = startX; x <= maxX; x += gridSize) {
    const line = document.createElementNS('http://www.w3.org/2000/svg', 'line')
    line.setAttribute('x1', x)
    line.setAttribute('y1', minY)
    line.setAttribute('x2', x)
    line.setAttribute('y2', maxY)
    line.setAttribute('stroke', '#ddd')
    line.setAttribute('stroke-width', 0.5)
    gridGroup.appendChild(line)
  }
  for (let y = startY; y <= maxY; y += gridSize) {
    const line = document.createElementNS('http://www.w3.org/2000/svg', 'line')
    line.setAttribute('x1', minX)
    line.setAttribute('y1', y)
    line.setAttribute('x2', maxX)
    line.setAttribute('y2', y)
    line.setAttribute('stroke', '#ddd')
    line.setAttribute('stroke-width', 0.5)
    gridGroup.appendChild(line)
  }
}
function renderRulers() {
  const viewSize = fullSize / zoomLevel
  const viewX = (fullSize / 2) - viewSize / 2 + fullMinX + viewOffsetX
  const viewY = (fullSize / 2) - viewSize / 2 + fullMinY + viewOffsetY
  // Horizontal Ruler
  const hRuler = document.getElementById('hRuler')
  if (hRuler) {
    hRuler.setAttribute('viewBox', `${viewX} 0 ${viewSize} 20`)
    hRuler.innerHTML = ''
    const g = document.createElementNS('http://www.w3.org/2000/svg', 'g')
    hRuler.appendChild(g)
    const bottomLine = document.createElementNS('http://www.w3.org/2000/svg', 'line')
    bottomLine.setAttribute('x1', viewX)
    bottomLine.setAttribute('y1', 20)
    bottomLine.setAttribute('x2', viewX + viewSize)
    bottomLine.setAttribute('y2', 20)
    bottomLine.setAttribute('stroke', '#000')
    bottomLine.setAttribute('stroke-width', 0.5)
    g.appendChild(bottomLine)
    const desiredScreenDist = 50
    const tickPx = desiredScreenDist / zoomLevel
    const idealCm = pxToUnit(tickPx, 'cm')
    const magnitude = Math.pow(10, Math.floor(Math.log10(idealCm)))
    const normalized = idealCm / magnitude
    let niceNormalized
    if (normalized < 1.5) niceNormalized = 1
    else if (normalized < 2.5) niceNormalized = 2
    else if (normalized < 7) niceNormalized = 5
    else niceNormalized = 10
    const niceCm = niceNormalized * magnitude
    const nicePx = unitToPx(niceCm, 'cm')
    let startPos = Math.ceil(viewX / nicePx) * nicePx
    for (let pos = startPos; pos < viewX + viewSize; pos += nicePx) {
      const line = document.createElementNS('http://www.w3.org/2000/svg', 'line')
      line.setAttribute('x1', pos)
      line.setAttribute('y1', 10)
      line.setAttribute('x2', pos)
      line.setAttribute('y2', 20)
      line.setAttribute('stroke', '#000')
      line.setAttribute('stroke-width', 0.5)
      g.appendChild(line)
      const text = document.createElementNS('http://www.w3.org/2000/svg', 'text')
      text.setAttribute('x', pos)
      text.setAttribute('y', 9)
      text.setAttribute('text-anchor', 'middle')
      text.setAttribute('font-size', 8)
      text.textContent = pxToUnit(pos, 'cm').toFixed(1)
      g.appendChild(text)
    }
  }
  // Vertical Ruler
  const vRuler = document.getElementById('vRuler')
  if (vRuler) {
    vRuler.setAttribute('viewBox', `0 ${viewY} 20 ${viewSize}`)
    vRuler.innerHTML = ''
    const vg = document.createElementNS('http://www.w3.org/2000/svg', 'g')
    vRuler.appendChild(vg)
    const rightLine = document.createElementNS('http://www.w3.org/2000/svg', 'line')
    rightLine.setAttribute('x1', 20)
    rightLine.setAttribute('y1', viewY)
    rightLine.setAttribute('x2', 20)
    rightLine.setAttribute('y2', viewY + viewSize)
    rightLine.setAttribute('stroke', '#000')
    rightLine.setAttribute('stroke-width', 0.5)
    vg.appendChild(rightLine)
    const desiredScreenDist = 50
    const tickPx = desiredScreenDist / zoomLevel
    const idealCm = pxToUnit(tickPx, 'cm')
    const magnitude = Math.pow(10, Math.floor(Math.log10(idealCm)))
    const normalized = idealCm / magnitude
    let niceNormalized
    if (normalized < 1.5) niceNormalized = 1
    else if (normalized < 2.5) niceNormalized = 2
    else if (normalized < 7) niceNormalized = 5
    else niceNormalized = 10
    const niceCm = niceNormalized * magnitude
    const nicePx = unitToPx(niceCm, 'cm')
    let startPos = Math.ceil(viewY / nicePx) * nicePx
    for (let pos = startPos; pos < viewY + viewSize; pos += nicePx) {
      const line = document.createElementNS('http://www.w3.org/2000/svg', 'line')
      line.setAttribute('x1', 10)
      line.setAttribute('y1', pos)
      line.setAttribute('x2', 20)
      line.setAttribute('y2', pos)
      line.setAttribute('stroke', '#000')
      line.setAttribute('stroke-width', 0.5)
      vg.appendChild(line)
      const text = document.createElementNS('http://www.w3.org/2000/svg', 'text')
      text.setAttribute('x', 10)
      text.setAttribute('y', pos)
      text.setAttribute('text-anchor', 'middle')
      text.setAttribute('dominant-baseline', 'central')
      text.setAttribute('font-size', 8)
      text.setAttribute('transform', `rotate(-90 ${10} ${pos})`)
      text.textContent = pxToUnit(pos, 'cm').toFixed(1)
      vg.appendChild(text)
    }
  }
}
function render(){
  defs.innerHTML=''
  contentGroup.innerHTML=''
  renderGrid()
  if (!document.getElementById('artboardClip')) {
    const clip = document.createElementNS('http://www.w3.org/2000/svg', 'clipPath')
    clip.id = 'artboardClip'
    const rect = document.createElementNS('http://www.w3.org/2000/svg', 'rect')
    rect.setAttribute('x', fullMinX)
    rect.setAttribute('y', fullMinY)
    rect.setAttribute('width', fullSize)
    rect.setAttribute('height', fullSize)
    clip.appendChild(rect)
    defs.appendChild(clip)
  }
  contentGroup.setAttribute('clip-path', 'url(#artboardClip)')
  state.elements.forEach(el=>{
    if (!el.visible) return;
    if(el.type==='ring'){
      const g=document.createElementNS('http://www.w3.org/2000/svg','g')
      g.setAttribute('transform',`rotate(${el.rotation || 0} ${el.cx} ${el.cy})`)
      const circle=document.createElementNS('http://www.w3.org/2000/svg','circle')
      circle.setAttribute('cx',el.cx)
      circle.setAttribute('cy',el.cy)
      circle.setAttribute('r',el.radius)
      circle.setAttribute('fill',el.fill)
      circle.setAttribute('stroke',el.stroke)
      circle.setAttribute('stroke-width',el.strokeWidth)
      g.appendChild(circle)
      g.setAttribute('data-id',el.id)
      g.style.cursor='pointer'
      contentGroup.appendChild(g)
    }
    if(el.type==='ellipse'){
      const g=document.createElementNS('http://www.w3.org/2000/svg','g')
      g.setAttribute('transform',`rotate(${el.rotation || 0} ${el.cx} ${el.cy})`)
      const ellipse=document.createElementNS('http://www.w3.org/2000/svg','ellipse')
      ellipse.setAttribute('cx',el.cx)
      ellipse.setAttribute('cy',el.cy)
      ellipse.setAttribute('rx',el.rx)
      ellipse.setAttribute('ry',el.ry)
      ellipse.setAttribute('fill',el.fill)
      ellipse.setAttribute('stroke',el.stroke)
      ellipse.setAttribute('stroke-width',el.strokeWidth)
      g.appendChild(ellipse)
      g.setAttribute('data-id',el.id)
      g.style.cursor='pointer'
      contentGroup.appendChild(g)
    }
    if(el.type==='rect'){
      const g=document.createElementNS('http://www.w3.org/2000/svg','g')
      g.setAttribute('transform',`rotate(${el.rotation || 0} ${el.cx} ${el.cy})`)
      const rect=document.createElementNS('http://www.w3.org/2000/svg','rect')
      rect.setAttribute('x',el.cx - el.width / 2)
      rect.setAttribute('y',el.cy - el.height / 2)
      rect.setAttribute('width',el.width)
      rect.setAttribute('height',el.height)
      rect.setAttribute('fill',el.fill)
      rect.setAttribute('stroke',el.stroke)
      rect.setAttribute('stroke-width',el.strokeWidth)
      g.appendChild(rect)
      g.setAttribute('data-id',el.id)
      g.style.cursor='pointer'
      contentGroup.appendChild(g)
    }
    if(el.type==='square'){
      const g=document.createElementNS('http://www.w3.org/2000/svg','g')
      g.setAttribute('transform',`rotate(${el.rotation || 0} ${el.cx} ${el.cy})`)
      const rect=document.createElementNS('http://www.w3.org/2000/svg','rect')
      rect.setAttribute('x',el.cx - el.side / 2)
      rect.setAttribute('y',el.cy - el.side / 2)
      rect.setAttribute('width',el.side)
      rect.setAttribute('height',el.side)
      rect.setAttribute('fill',el.fill)
      rect.setAttribute('stroke',el.stroke)
      rect.setAttribute('stroke-width',el.strokeWidth)
      g.appendChild(rect)
      g.setAttribute('data-id',el.id)
      g.style.cursor='pointer'
      contentGroup.appendChild(g)
    }
    if(el.type==='octagon'){
      const g=document.createElementNS('http://www.w3.org/2000/svg','g')
      g.setAttribute('transform',`rotate(${el.rotation || 0} ${el.cx} ${el.cy})`)
      const polygon=document.createElementNS('http://www.w3.org/2000/svg','polygon')
      const points = calculateOctagonPoints(el.cx, el.cy, el.radius)
      polygon.setAttribute('points',points)
      polygon.setAttribute('fill',el.fill)
      polygon.setAttribute('stroke',el.stroke)
      polygon.setAttribute('stroke-width',el.strokeWidth)
      g.appendChild(polygon)
      g.setAttribute('data-id',el.id)
      g.style.cursor='pointer'
      contentGroup.appendChild(g)
    }
    if(el.type==='parallelogram'){
      const g=document.createElementNS('http://www.w3.org/2000/svg','g')
      g.setAttribute('transform',`rotate(${el.rotation || 0} ${el.cx} ${el.cy})`)
      const polygon=document.createElementNS('http://www.w3.org/2000/svg','polygon')
      const skew = 80
      const points = [
        el.cx - el.base / 2, el.cy + el.height / 2,
        el.cx - el.base / 2 + skew, el.cy - el.height / 2,
        el.cx + el.base / 2 + skew, el.cy - el.height / 2,
        el.cx + el.base / 2, el.cy + el.height / 2
      ].join(',')
      polygon.setAttribute('points',points)
      polygon.setAttribute('fill',el.fill)
      polygon.setAttribute('stroke',el.stroke)
      polygon.setAttribute('stroke-width',el.strokeWidth)
      g.appendChild(polygon)
      g.setAttribute('data-id',el.id)
      g.style.cursor='pointer'
      contentGroup.appendChild(g)
    }
    if(el.type==='textonpath'){
      let d = ''
      let effCx = el.cx, effCy = el.cy, effRotation = el.rotation || 0
      let effRadius = el.radius
      let side = el.side
      let shape = null
      if (el.shapeId) {
        shape = state.elements.find(x=>x.id===el.shapeId)
        if (shape) {
          effCx = shape.cx
          effCy = shape.cy
          effRotation = shape.rotation || 0
          if (shape.type === 'ring') {
            effRadius = shape.radius
          }
        }
      }
      const r = effRadius
      const isFull = el.align === 'full'
      const isCircle = shape ? shape.type === 'ring' : true
      const isEllipse = shape ? shape.type === 'ellipse' : false
      const isRectOrSquare = shape ? (shape.type === 'rect' || shape.type === 'square') : false
      if (isCircle) {
        const sweep = side === 'top' ? 0 : 1
        if (isFull) {
          const epsilon = side === 'top' ? -0.0001 : 0.0001
          d = `M ${effCx + r} ${effCy} a ${r} ${r} 0 1 ${sweep} ${epsilon} 0`
        } else {
          d = `M ${effCx - r} ${effCy} a ${r} ${r} 0 0 ${sweep} ${2*r} 0`
        }
      } else if (isEllipse) {
        const rx = shape.rx
        const ry = shape.ry
        const sweep = side === 'top' ? 0 : 1
        if (isFull) {
          d = generatePathD(shape, side) // fallback to full closed for ellipse full
        } else {
          d = `M ${effCx - rx} ${effCy} A ${rx} ${ry} 0 0 ${sweep} ${effCx + rx} ${effCy}`
        }
      } else if (isRectOrSquare) {
        const width = shape.width || shape.side
        const height = shape.height || shape.side
        const x = effCx - width / 2
        const y = effCy - height / 2
        if (isFull) {
          d = generatePathD(shape, side) // full closed
        } else {
          if (side === 'top') {
            d = `M ${x} ${y} H ${x + width}`
          } else {
            d = `M ${x} ${y + height} H ${x + width}`
          }
        }
      } else {
        d = generatePathD(shape, side)
      }
      if (!d) return;
      const path=document.createElementNS('http://www.w3.org/2000/svg','path')
      path.setAttribute('id',el.pathId)
      path.setAttribute('d',d)
      defs.appendChild(path)
      const g=document.createElementNS('http://www.w3.org/2000/svg','g')
      g.setAttribute('transform',`rotate(${effRotation} ${effCx} ${effCy})`)
      g.setAttribute('data-id',el.id)
      g.style.cursor='pointer'
      const text=document.createElementNS('http://www.w3.org/2000/svg','text')
      text.setAttribute('text-anchor','middle')
      text.setAttribute('dominant-baseline','middle')
      text.style.fontSize=el.fontSize+'px'
      text.style.fontFamily=el.fontFamily || 'Arial'
      text.style.letterSpacing=el.letterSpacing+'px'
      text.style.fill=el.color
      text.style.stroke=el.stroke
      text.style.strokeWidth=el.strokeWidth+'px'
      text.style.fontWeight=el.bold?'bold':'normal'
      text.style.fontStyle=el.italic?'italic':'normal'
      text.style.textTransform=el.transform || 'none'
      text.style.textDecoration=el.decoration || 'none'
      const textPath=document.createElementNS('http://www.w3.org/2000/svg','textPath')
      textPath.setAttributeNS('http://www.w3.org/1999/xlink','href','#'+el.pathId)
      const baseOffset = el.align === 'center' ? 50 : el.align === 'left' ? 0 : el.align === 'right' ? 100 : 0;
      const offset = isFull ? el.offset : baseOffset + (el.offset || 0)
      textPath.setAttribute('startOffset', offset + '%')
      const anchor = el.align === 'center' ? 'middle' : el.align === 'right' ? 'end' : el.align === 'left' ? 'start' : 'start'
      textPath.setAttribute('text-anchor', anchor)
      textPath.textContent=el.text
      text.appendChild(textPath)
      g.appendChild(text)
      contentGroup.appendChild(g)
      if (isFull) {
        text.style.letterSpacing = '0px'
        const pathLength = path.getTotalLength()
        const textLength = textPath.getComputedTextLength()
        if (el.text.length > 1 && textLength > 0) {
          const newSpacing = (pathLength - textLength) / (el.text.length - 1)
          text.style.letterSpacing = newSpacing + 'px'
          el.letterSpacing = newSpacing
        }
      }
    }
    if(el.type==='textline'){
      const g=document.createElementNS('http://www.w3.org/2000/svg','g')
      g.setAttribute('transform',`rotate(${el.rotation||0} ${el.cx} ${el.cy})`)
      g.setAttribute('data-id',el.id)
      g.style.cursor='pointer'
      const text=document.createElementNS('http://www.w3.org/2000/svg','text')
      text.setAttribute('x',el.cx)
      text.setAttribute('y',el.cy)
      text.setAttribute('text-anchor', el.align === 'left' ? 'start' : el.align === 'right' ? 'end' : 'middle')
      text.setAttribute('dominant-baseline','middle')
      text.style.fontSize=el.fontSize+'px'
      text.style.fontFamily=el.fontFamily || 'Arial'
      text.style.letterSpacing=el.letterSpacing+'px'
      text.style.fill=el.color
      text.style.stroke=el.stroke
      text.style.strokeWidth=el.strokeWidth+'px'
      text.style.fontWeight=el.bold?'bold':'normal'
      text.style.fontStyle=el.italic?'italic':'normal'
      text.style.textTransform=el.transform || 'none'
      text.style.textDecoration=el.decoration || 'none'
      const lines = el.text.split('\n')
      lines.forEach((line, index) => {
        const tspan = document.createElementNS('http://www.w3.org/2000/svg', 'tspan')
        tspan.setAttribute('x', el.cx)
        tspan.setAttribute('dy', index > 0 ? `${el.lineHeight * el.fontSize}px` : '0')
        tspan.textContent = line
        text.appendChild(tspan)
      })
      g.appendChild(text)
      contentGroup.appendChild(g)
    }
    if(el.type==='icon'){
      const g=document.createElementNS('http://www.w3.org/2000/svg','g')
      g.setAttribute('transform',`rotate(${el.rotation||0} ${el.cx} ${el.cy})`)
      g.setAttribute('data-id',el.id)
      g.style.cursor='pointer'
      const foreign=document.createElementNS('http://www.w3.org/2000/svg','foreignObject')
      const size = el.fontSize
      foreign.setAttribute('x',el.cx - size / 2)
      foreign.setAttribute('y',el.cy - size / 2)
      foreign.setAttribute('width',size)
      foreign.setAttribute('height',size)
      const div=document.createElement('div')
      div.setAttribute('xmlns','http://www.w3.org/1999/xhtml')
      div.style.width = '100%'
      div.style.height = '100%'
      div.style.display = 'flex'
      div.style.alignItems = 'center'
      div.style.justifyContent = 'center'
      div.style.color = el.color
      div.style.fontSize = `${size}px`
      div.innerHTML = `<i class="${el.iconClass}"></i>`
      foreign.appendChild(div)
      g.appendChild(foreign)
      contentGroup.appendChild(g)
    }
    if(el.type==='image'){
      const g=document.createElementNS('http://www.w3.org/2000/svg','g')
      g.setAttribute('transform',`rotate(${el.rotation || 0} ${el.cx} ${el.cy})`)
      const img=document.createElementNS('http://www.w3.org/2000/svg','image')
      img.setAttribute('href',el.href)
      img.setAttribute('x',el.cx - el.width / 2)
      img.setAttribute('y',el.cy - el.height / 2)
      img.setAttribute('width',el.width)
      img.setAttribute('height',el.height)
      g.appendChild(img)
      g.setAttribute('data-id',el.id)
      g.style.cursor='pointer'
      contentGroup.appendChild(g)
    }
    if(el.type==='embedsvg'){
      const g=document.createElementNS('http://www.w3.org/2000/svg','g')
      g.setAttribute('transform',`rotate(${el.rotation || 0} ${el.cx} ${el.cy}) scale(${el.scale}) translate(${-el.width/2 + el.cx/el.scale} ${-el.height/2 + el.cy/el.scale})`)
      const foreign=document.createElementNS('http://www.w3.org/2000/svg','foreignObject')
      foreign.setAttribute('x',0)
      foreign.setAttribute('y',0)
      foreign.setAttribute('width',el.width)
      foreign.setAttribute('height',el.height)
      const div=document.createElement('div')
      div.setAttribute('xmlns','http://www.w3.org/1999/xhtml')
      div.innerHTML=el.svgString
      foreign.appendChild(div)
      g.appendChild(foreign)
      g.setAttribute('data-id',el.id)
      g.style.cursor='pointer'
      contentGroup.appendChild(g)
    }
  })

  attachInteractivity()
  fullSize = unitToPx(10, 'cm') // Ensure 10x10cm artboard
  fullMinX = 0
  fullMinY = 0
  svgRoot.setAttribute('width', fullSize)
  svgRoot.setAttribute('height', fullSize)
  let watermarkGroup = document.getElementById('watermarkGroup');
  if (!watermarkGroup) {
    watermarkGroup = document.createElementNS('http://www.w3.org/2000/svg', 'g');
    watermarkGroup.id = 'watermarkGroup';
    svgRoot.insertBefore(watermarkGroup, contentGroup);
  }
  watermarkGroup.innerHTML = '';
  let pattern = defs.querySelector('#watermarkPattern');
  if (!pattern) {
    pattern = document.createElementNS('http://www.w3.org/2000/svg', 'pattern');
    pattern.id = 'watermarkPattern';
    defs.appendChild(pattern);
  }
  pattern.innerHTML = '';
  pattern.setAttribute('patternUnits', 'userSpaceOnUse');
  pattern.setAttribute('width', '500');
  pattern.setAttribute('height', '500');
  pattern.setAttribute('patternTransform', 'rotate(-45)');
  const patText = document.createElementNS('http://www.w3.org/2000/svg', 'text');
  patText.setAttribute('x', '150');
  patText.setAttribute('y', '150');
  patText.setAttribute('x', '80');
  patText.setAttribute('font-size', '25');
  patText.setAttribute('fill', 'rgba(0,0,0,0.1)');
  patText.setAttribute('text-anchor', 'middle');
  patText.setAttribute('dominant-baseline', 'middle');
  patText.textContent = 'PIXEL STAMP';
  pattern.appendChild(patText);
  const wmRect = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
  wmRect.setAttribute('x', fullMinX);
  wmRect.setAttribute('y', fullMinY);
  wmRect.setAttribute('width', fullSize);
  wmRect.setAttribute('height', fullSize);
  wmRect.setAttribute('fill', 'url(#watermarkPattern)');
  watermarkGroup.appendChild(wmRect);
  updateViewBox()
  renderLayers()
}
function attachInteractivity(){
  const items = contentGroup.querySelectorAll('[data-id]')
  items.forEach(node => {
    const newNode = node.cloneNode(true)
    node.parentNode.replaceChild(newNode, node)
    newNode.onclick = e => {
      e.stopPropagation()
      const id = newNode.getAttribute('data-id')
      const clickedEl = state.elements.find(x => x.id === id)
      if (attaching && clickedEl && ['ring', 'ellipse', 'rect', 'square', 'octagon', 'parallelogram'].includes(clickedEl.type)) {
        const selectedEl = state.elements.find(x => x.id === state.selected)
        if (selectedEl && selectedEl.type === 'ring') {
          selectedEl.shapeId = id
          delete selectedEl.cx
          delete selectedEl.cy
          delete selectedEl.rotation
          if (clickedEl.type !== 'ring') {
            delete selectedEl.radius
          }
          attaching = false
          document.body.style.cursor = 'default'
          render()
        }
      } else {
        selectById(id)
      }
    }
    const el = state.elements.find(x => x.id === newNode.getAttribute('data-id'))
    if (!(el.type === 'textonpath' && el.shapeId)) {
      newNode.addEventListener('mousedown', e => {
        selectById(newNode.getAttribute('data-id'))
        saveState()
        dragging = true
        document.body.style.cursor = 'move'
        const pt = svgRoot.createSVGPoint()
        pt.x = e.clientX
        pt.y = e.clientY
        const svgP = pt.matrixTransform(svgRoot.getScreenCTM().inverse())
        startMouseX = svgP.x
        startMouseY = svgP.y
        const el = state.elements.find(x => x.id === state.selected)
        startX = el.cx
        startY = el.cy
        e.stopPropagation()
      })
    }
  })
}

document.addEventListener('mousemove', e => {
  if (dragging) {
    const pt = svgRoot.createSVGPoint()
    pt.x = e.clientX
    pt.y = e.clientY
    const svgP = pt.matrixTransform(svgRoot.getScreenCTM().inverse())
    const dx = svgP.x - startMouseX
    const dy = svgP.y - startMouseY
    const el = state.elements.find(x => x.id === state.selected)
    el.cx = startX + dx
    el.cy = startY + dy
    render()
  }
})
document.addEventListener('mouseup', () => {
  if (dragging) {
    dragging = false
    document.body.style.cursor = 'default'
  }
})
function renderLayers(){
  layersEl.querySelectorAll('.item')?.forEach(n=>n.remove())
  for(let i=state.elements.length-1;i>=0;i--){
    const el=state.elements[i]
    const div=document.createElement('div')
    div.className='item'+(state.selected===el.id?' active':'')
    div.innerHTML=`<div>${el.type} <small>${el.id.slice(-4)}</small></div>
      <div style='display:flex;gap:4px'>
        <button data-action='toggle' data-id='${el.id}'><i class="ri-eye${el.visible ? '' : '-off'}-line"></i></button>
        <button data-action='up' data-id='${el.id}'>↑</button>
        <button data-action='down' data-id='${el.id}'>↓</button>
        <button data-action='dup' data-id='${el.id}'><i class="ri-file-copy-line"></i></button>
        <button data-action='del' data-id='${el.id}'>×</button>
      </div>`
    layersEl.appendChild(div)
    div.onclick=()=>selectById(el.id)
  }
  layersEl.querySelectorAll('button').forEach(b=>{
    b.onclick=e=>{
      e.stopPropagation()
      saveState()
      const id=b.getAttribute('data-id')
      const action=b.getAttribute('data-action')
      const idx=state.elements.findIndex(x=>x.id===id)
      if(idx===-1)return
      if(action==='up'&&idx<state.elements.length-1){
        const [item]=state.elements.splice(idx,1)
        state.elements.splice(idx+1,0,item)
      }
      if(action==='down'&&idx>0){
        const [item]=state.elements.splice(idx,1)
        state.elements.splice(idx-1,0,item)
      }

      if(action ==='dup'){

//........Dup......................................

        const originalElement = state.elements[idx]
        if (!originalElement) {
          console.warn('No element found set at index:', idx);
          return;
        }
        const duplicatedElement = {
          ...originalElement,
          id: uid(originalElement.type)
        };
        state.elements.splice(idx + 1, 0, duplicatedElement);

        // const copy = {...state.elements[idx], id:uid(el.type)}
        // state.elements.splice(idx+1,0,copy)
        // selectById(copy.id)
      }
//...................................................

      if(action==='del'){
        state.elements.splice(idx,1)
        if(state.selected===id)state.selected=null
      }
      if(action==='toggle'){
        const el = state.elements.find(x=>x.id===id)
        el.visible = !el.visible
      }
      render()
    }
  })
}
function selectById(id){
  state.selected=id
  const el=state.elements.find(x=>x.id===id)
  const contentDiv = document.getElementById('content').parentNode
  const fontFamilyDiv = document.getElementById('fontFamily').parentNode
  const alignDiv = document.getElementById('alignDiv')
  const transformDiv = document.getElementById('transformDiv')
  const decorationDiv = document.getElementById('decorationDiv')
  const fontSizeDiv = document.getElementById('fontSize').parentNode
  const letterSpacingDiv = document.getElementById('letterSpacing').parentNode
  const strokeWidthDiv = document.getElementById('strokeWidth').parentNode
  const primarySizeDiv = document.getElementById('primarySize')
  const secondarySizeDiv = document.getElementById('secondarySize')
  const lineHeightDiv = document.getElementById('lineHeightDiv')
  const rotationDiv = document.getElementById('rotationDiv')
  const textSideDiv = document.getElementById('textSideDiv')
  const offsetDiv = document.getElementById('offsetDiv')
  const attachDiv = document.getElementById('attachDiv')
  const fillGroup = document.getElementById('fillGroup')
  const formatBtns = document.querySelector('.format-btns')
  const textColorGroup = document.getElementById('textColor').parentNode.parentNode
  const strokeColorGroup = document.getElementById('strokeColor').parentNode.parentNode
  if(!el){
    state.selected = null
    contentDiv.style.display = 'block'
    fontFamilyDiv.style.display = 'block'
    alignDiv.style.display = 'none'
    transformDiv.style.display = 'none'
    decorationDiv.style.display = 'none'
    fontSizeDiv.style.display = 'block'
    letterSpacingDiv.style.display = 'block'
    strokeWidthDiv.style.display = 'block'
    primarySizeDiv.style.display = 'none'
    secondarySizeDiv.style.display = 'none'
    lineHeightDiv.style.display = 'none'
    rotationDiv.style.display = 'block'
    textSideDiv.style.display = 'none'
    offsetDiv.style.display = 'none'
    attachDiv.style.display = 'none'
    fillGroup.style.display = 'none'
    formatBtns.style.display = 'flex'
    renderLayers()
    return
  }
  // Reset displays
  contentDiv.style.display = 'block'
  fontFamilyDiv.style.display = 'block'
  alignDiv.style.display = 'none'
  transformDiv.style.display = 'none'
  decorationDiv.style.display = 'none'
  fontSizeDiv.style.display = 'block'
  letterSpacingDiv.style.display = 'block'
  strokeWidthDiv.style.display = 'block'
  primarySizeDiv.style.display = 'block'
  secondarySizeDiv.style.display = 'none'
  lineHeightDiv.style.display = 'none'
  rotationDiv.style.display = 'block'
  textSideDiv.style.display = 'none'
  offsetDiv.style.display = 'none'
  attachDiv.style.display = 'none'
  fillGroup.style.display = 'none'
  formatBtns.style.display = 'flex'
  textColorGroup.style.display = 'block'
  strokeColorGroup.style.display = 'block'
  fontSizeDiv.querySelector('label').textContent = 'Font size (px)'
  textColorGroup.querySelector('label').textContent = 'Text Color'
  document.getElementById('content').value=el.text||''
  document.getElementById('fontSize').value=el.fontSize||24
  document.getElementById('fontFamily').value=el.fontFamily||'Arial'
  document.getElementById('strokeWidth').value=el.strokeWidth||0
  document.getElementById('letterSpacing').value=el.letterSpacing||0
  document.getElementById('textRotation').value=el.rotation||0
  document.getElementById('textColor').value=el.color||'#000000'
  document.getElementById('strokeColor').value=el.stroke||'#000000'
  document.getElementById('boldBtn').style.fontWeight=el.bold?'bold':'normal'
  document.getElementById('italicBtn').style.fontStyle=el.italic?'italic':'normal'
  const unit = currentUnit
  const primaryLabel = document.getElementById('primaryLabel')
  const secondaryLabel = document.getElementById('secondaryLabel')
  const offsetLabel = document.getElementById('offsetLabel')
  let primaryVal, secondaryVal, primaryMin, primaryMax, primaryStep
  if (el.type === 'embedsvg') {
    primaryLabel.textContent = 'Scale'
    primaryVal = el.scale
    primaryMin = 0.1
    primaryMax = 3
    primaryStep = 0.1
    contentDiv.style.display = 'none'
    fontFamilyDiv.style.display = 'none'
    fontSizeDiv.style.display = 'none'
    letterSpacingDiv.style.display = 'none'
    strokeWidthDiv.style.display = 'none'
    textColorGroup.style.display = 'none'
    strokeColorGroup.style.display = 'none'
    formatBtns.style.display = 'none'
  } else {
    primaryMin = 1
    primaryStep = 0.1
    let physicalMaxCm = 10
    if (['ring', 'octagon', 'ellipse'].includes(el.type) || (el.type === 'textonpath' && primaryLabel.textContent.includes('Radius'))) {
      physicalMaxCm = 5
    }
    primaryMax = physicalMaxCm
    switch(el.type){
      case 'ring':
      case 'octagon':
        primaryLabel.textContent = `Radius (cm)`
        primaryVal = pxToUnit(el.radius, unit)
        contentDiv.style.display = 'none'
        fontFamilyDiv.style.display = 'none'
        alignDiv.style.display = 'none'
        transformDiv.style.display = 'none'
        decorationDiv.style.display = 'none'
        fontSizeDiv.style.display = 'none'
        letterSpacingDiv.style.display = 'none'
        formatBtns.style.display = 'none'
        break
      case 'ellipse':
        primaryLabel.textContent = `Rx (cm)`
        secondaryLabel.textContent = `Ry (cm)`
        secondarySizeDiv.style.display = 'block'
        primaryVal = pxToUnit(el.rx, unit)
        secondaryVal = pxToUnit(el.ry, unit)
        contentDiv.style.display = 'none'
        fontFamilyDiv.style.display = 'none'
        alignDiv.style.display = 'none'
        transformDiv.style.display = 'none'
        decorationDiv.style.display = 'none'
        fontSizeDiv.style.display = 'none'
        letterSpacingDiv.style.display = 'none'
        formatBtns.style.display = 'none'
        break
      case 'rect':
        primaryLabel.textContent = `Width (cm)`
        secondaryLabel.textContent = `Height (cm)`
        secondarySizeDiv.style.display = 'block'
        primaryVal = pxToUnit(el.width, unit)
        secondaryVal = pxToUnit(el.height, unit)
        contentDiv.style.display = 'none'
        fontFamilyDiv.style.display = 'none'
        alignDiv.style.display = 'none'
        transformDiv.style.display = 'none'
        decorationDiv.style.display = 'none'
        fontSizeDiv.style.display = 'none'
        letterSpacingDiv.style.display = 'none'
        formatBtns.style.display = 'none'
        break
      case 'square':
        primaryLabel.textContent = `Side (cm)`
        primaryVal = pxToUnit(el.side, unit)
        contentDiv.style.display = 'none'
        fontFamilyDiv.style.display = 'none'
        alignDiv.style.display = 'none'
        transformDiv.style.display = 'none'
        decorationDiv.style.display = 'none'
        fontSizeDiv.style.display = 'none'
        letterSpacingDiv.style.display = 'none'
        formatBtns.style.display = 'none'
        break
      case 'parallelogram':
        primaryLabel.textContent = `Base (cm)`
        secondaryLabel.textContent = `Height (cm)`
        secondarySizeDiv.style.display = 'block'
        primaryVal = pxToUnit(el.base, unit)
        secondaryVal = pxToUnit(el.height, unit)
        contentDiv.style.display = 'none'
        fontFamilyDiv.style.display = 'none'
        alignDiv.style.display = 'none'
        transformDiv.style.display = 'none'
        decorationDiv.style.display = 'none'
        fontSizeDiv.style.display = 'none'
        letterSpacingDiv.style.display = 'none'
        formatBtns.style.display = 'none'
        break
      case 'image':
        primaryLabel.textContent = `Width (cm)`
        secondaryLabel.textContent = `Height (cm)`
        secondarySizeDiv.style.display = 'block'
        primaryVal = pxToUnit(el.width, unit)
        secondaryVal = pxToUnit(el.height, unit)
        contentDiv.style.display = 'none'
        fontFamilyDiv.style.display = 'none'
        alignDiv.style.display = 'none'
        transformDiv.style.display = 'none'
        decorationDiv.style.display = 'none'
        fontSizeDiv.style.display = 'none'
        letterSpacingDiv.style.display = 'none'
        strokeWidthDiv.style.display = 'none'
        textColorGroup.style.display = 'none'
        strokeColorGroup.style.display = 'none'
        formatBtns.style.display = 'none'
        break
      case 'textonpath':
        alignDiv.style.display = 'block'
        transformDiv.style.display = 'block'
        decorationDiv.style.display = 'block'
        offsetDiv.style.display = 'block'
        attachDiv.style.display = 'block'
        document.getElementById('textAlign').value = el.align || 'center'
        document.getElementById('textTransform').value = el.transform || 'none'
        document.getElementById('textDecoration').value = el.decoration || 'none'
        document.getElementById('textOffset').value = el.offset || 0
        offsetLabel.textContent = el.align === 'full' ? 'Start Position (%)' : 'Offset (%)'
        if (el.shapeId) {
          document.getElementById('attachBtn').style.display = 'none'
          document.getElementById('detachBtn').style.display = 'block'
          const shape = state.elements.find(x=>x.id===el.shapeId)
          textSideDiv.style.display = 'block'
          document.getElementById('textSide').value = el.side || 'top'
          if (['octagon', 'ellipse'].includes(shape.type)) {
            textSideDiv.style.display = 'none'
            el.side = 'top'
          }
          if (shape.type === 'ring') {
            primarySizeDiv.style.display = 'block'
            primaryLabel.textContent = `Text Radius (cm)`
            primaryVal = pxToUnit(el.radius, unit)
            secondarySizeDiv.style.display = 'none'
            rotationDiv.style.display = 'none'
          } else {
            primarySizeDiv.style.display = 'none'
            secondarySizeDiv.style.display = 'none'
            rotationDiv.style.display = 'none'
          }
        } else {
          document.getElementById('attachBtn').style.display = 'block'
          document.getElementById('detachBtn').style.display = 'none'
          primarySizeDiv.style.display = 'block'
          primaryLabel.textContent = `Radius (cm)`
          primaryVal = pxToUnit(el.radius, unit)
          rotationDiv.style.display = 'block'
          textSideDiv.style.display = 'block'
          document.getElementById('textSide').value = el.side || 'top'
        }
        break
      case 'textline':
        lineHeightDiv.style.display = 'block'
        document.getElementById('lineHeight').value = el.lineHeight || 1.2
        alignDiv.style.display = 'block'
        transformDiv.style.display = 'block'
        decorationDiv.style.display = 'block'
        document.getElementById('textAlign').value = el.align || 'center'
        document.getElementById('textTransform').value = el.transform || 'none'
        document.getElementById('textDecoration').value = el.decoration || 'none'
        primarySizeDiv.style.display = 'none'
        break
      case 'icon':
        contentDiv.style.display = 'none'
        fontFamilyDiv.style.display = 'none'
        alignDiv.style.display = 'none'
        transformDiv.style.display = 'none'
        decorationDiv.style.display = 'none'
        letterSpacingDiv.style.display = 'none'
        strokeWidthDiv.style.display = 'none'
        primarySizeDiv.style.display = 'none'
        secondarySizeDiv.style.display = 'none'
        lineHeightDiv.style.display = 'none'
        textSideDiv.style.display = 'none'
        offsetDiv.style.display = 'none'
        attachDiv.style.display = 'none'
        fillGroup.style.display = 'none'
        formatBtns.style.display = 'none'
        strokeColorGroup.style.display = 'none'
        fontSizeDiv.querySelector('label').textContent = 'Icon Size (px)'
        textColorGroup.querySelector('label').textContent = 'Icon Color'
        document.getElementById('fontSize').value = el.fontSize
        document.getElementById('textColor').value = el.color
        break
    }
  }
  document.getElementById('radius').min = primaryMin
  document.getElementById('radius').max = primaryMax
  document.getElementById('radius').step = primaryStep
  document.getElementById('radius').value = primaryVal ? primaryVal.toFixed(2) : ''
  if (secondarySizeDiv.style.display !== 'none') {
    let secondaryPhysicalMaxCm = physicalMaxCm
    if (['rect', 'parallelogram', 'image'].includes(el.type)) {
      secondaryPhysicalMaxCm = 10
    }
    let secondaryMax = secondaryPhysicalMaxCm
    document.getElementById('secondarySizeInput').min = primaryMin
    document.getElementById('secondarySizeInput').max = secondaryMax
    document.getElementById('secondarySizeInput').step = primaryStep
    document.getElementById('secondarySizeInput').value = secondaryVal ? secondaryVal.toFixed(2) : ''
  }
  const shapeTypes = ['ring', 'ellipse', 'rect', 'square', 'octagon', 'parallelogram']
  if (shapeTypes.includes(el.type)) {
    fillGroup.style.display = 'flex'
    document.getElementById('enableFill').checked = el.fill !== 'none'
    document.getElementById('fillColor').value = el.fill !== 'none' ? el.fill : '#ffffff'
    document.getElementById('fillColor').disabled = el.fill === 'none'
    textColorGroup.style.display = 'none'
    strokeColorGroup.style.display = 'block'
    strokeColorGroup.querySelector('label').textContent = 'Stroke Color'
    contentDiv.style.display = 'none'
    fontFamilyDiv.style.display = 'none'
    fontSizeDiv.style.display = 'none'
    letterSpacingDiv.style.display = 'none'
    formatBtns.style.display = 'none'
  }
  renderLayers()
}
function updateElement(prop,val){
  if(!state.selected)return
  saveState()
  const el=state.elements.find(x=>x.id===state.selected)
  if(!el)return
  if(prop==='primarySize'){
    if(el.type==='embedsvg'){
      el.scale = val
    } else if (el.type === 'textonpath') {
      val = unitToPx(val, currentUnit)
      el.radius = val
    } else {
      val = unitToPx(val, currentUnit)
      switch(el.type){
        case 'ring':
        case 'octagon':
          el.radius = val
          break
        case 'ellipse':
          el.rx = val
          break
        case 'rect':
          el.width = val
          break
        case 'square':
          el.side = val
          break
        case 'parallelogram':
          el.base = val
          break
        case 'image':
          el.width = val
          break
      }
    }
  } else if(prop==='secondarySize'){
    val = unitToPx(val, currentUnit)
    switch(el.type){
      case 'ellipse':
        el.ry = val
        break
      case 'rect':
        el.height = val
        break
      case 'parallelogram':
        el.height = val
        break
      case 'image':
        el.height = val
        break
    }
  } else if(prop==='strokeWidth'){
    el.strokeWidth = val
  } else if(prop==='rotation'){
    el.rotation = val
  } else if(prop==='letterSpacing'){
    el.letterSpacing = val
  } else if(prop==='fontSize'){
    el.fontSize = val
  } else if(prop==='fontFamily'){
    el.fontFamily = val
  } else if(prop==='text'){
    el.text = val
  } else if(prop==='color'){
    el.color = val
  } else if(prop==='stroke'){
    el.stroke = val
  } else if(prop==='fill'){
    el.fill = val
  } else if(prop==='lineHeight'){
    el.lineHeight = val
  } else if(prop==='side'){
    el.side = val
  } else if(prop==='align'){
    el.align = val
  } else if(prop==='transform'){
    el.transform = val
  } else if(prop==='decoration'){
    el.decoration = val
  } else if(prop==='offset'){
    el.offset = val
  }
  render()
}
function showTemplates(){
  const grid=document.getElementById('templatesGrid')
  grid.innerHTML=''
  TEMPLATES.forEach(tmpl=>{
    const card=document.createElement('div')
    card.className='template-card'
    card.innerHTML=`<div class="template-preview">${tmpl.icon}</div><h3>${tmpl.name}</h3><p>Custom editable</p>`
    card.onclick=()=>{
      newStamp()
      tmpl.setup()
      templatesModal.classList.remove('show')
    }
    grid.appendChild(card)
  })
  templatesModal.classList.add('show')
}
function showIconsModal() {
  const modal = document.getElementById('iconsModal')
  modal.classList.add('show')
  const tabs = document.getElementById('categoryTabs')
  tabs.innerHTML = ''
  const grid = document.getElementById('iconsGrid')
  let activeCat = Object.keys(ICON_CATEGORIES)[0]
  function showCategory(cat) {
    grid.innerHTML = ''
    ICON_CATEGORIES[cat].forEach(icon => {
      const card = document.createElement('div')
      card.className = 'template-card'
      card.innerHTML = `<div class="template-preview"><i class="ri-${icon}"></i></div><h3>${icon.split('-')[0]}</h3>`
      card.onclick = () => {
        addIcon(`ri-${icon}`)
        modal.classList.remove('show')
      }
      grid.appendChild(card)
    })
  }
  Object.keys(ICON_CATEGORIES).forEach(cat => {
    const btn = document.createElement('button')
    btn.textContent = cat
    btn.onclick = () => {
      tabs.querySelectorAll('button').forEach(b => b.classList.remove('primary'))
      btn.classList.add('primary')
      showCategory(cat)
    }
    tabs.appendChild(btn)
  })
  tabs.firstChild.classList.add('primary')
  showCategory(activeCat)
}
document.getElementById('print').addEventListener('click', () => {
  showPaymentModal('print')
})
document.getElementById('templatesBtn').onclick=showTemplates
document.getElementById('closeModal').onclick=()=>templatesModal.classList.remove('show')
templatesModal.onclick=e=>{if(e.target===templatesModal)templatesModal.classList.remove('show')}
document.getElementById('addIcon').onclick=showIconsModal
document.getElementById('closeIconsModal').onclick=()=>iconsModal.classList.remove('show')
iconsModal.onclick=e=>{if(e.target===iconsModal)iconsModal.classList.remove('show')}
document.getElementById('newStamp').onclick=newStamp
document.getElementById('addRing').onclick=addRing
document.getElementById('addEllipse').onclick=addEllipse
document.getElementById('addRectangle').onclick=addRectangle
document.getElementById('addSquare').onclick=addSquare
document.getElementById('addOctagon').onclick=addOctagon
document.getElementById('addTextPath').onclick=addTextOnPath
document.getElementById('addTextLine').onclick=addTextLine
document.getElementById('btnUpload').onclick=()=>document.getElementById('upload').click()
document.getElementById('upload').onchange=e=>{if(e.target.files[0])uploadFile(e.target.files[0])}
document.getElementById('undoBtn').onclick=undo
document.getElementById('redoBtn').onclick=redo
document.getElementById('toggleGrid').onclick=()=>{
  showGrid = !showGrid
  render()
}
document.getElementById('content').addEventListener('input',e=>{updateElement('text',e.target.value)})
document.getElementById('fontSize').addEventListener('input',e=>{
  updateElement('fontSize',Number(e.target.value))
})
document.getElementById('fontFamily').addEventListener('change',e=>{
  updateElement('fontFamily',e.target.value)
})
document.getElementById('radius').addEventListener('input',e=>{
  updateElement('primarySize',Number(e.target.value))
})
document.getElementById('secondarySizeInput').addEventListener('input',e=>{
  updateElement('secondarySize',Number(e.target.value))
})
document.getElementById('strokeWidth').addEventListener('input',e=>{
  updateElement('strokeWidth',Number(e.target.value))
})
document.getElementById('letterSpacing').addEventListener('input',e=>{
  updateElement('letterSpacing',Number(e.target.value))
})
document.getElementById('textRotation').addEventListener('input',e=>{
  updateElement('rotation',Number(e.target.value))
})
document.getElementById('textColor').addEventListener('input',e=>{updateElement('color',e.target.value)})
document.getElementById('strokeColor').addEventListener('input',e=>{
  updateElement('stroke', e.target.value)
})
document.getElementById('fillColor').addEventListener('input',e=>{
  if (document.getElementById('enableFill').checked) {
    updateElement('fill', e.target.value)
  }
})
document.getElementById('enableFill').addEventListener('change',e=>{
  const colorInput = document.getElementById('fillColor')
  colorInput.disabled = !e.target.checked
  updateElement('fill', e.target.checked ? colorInput.value : 'none')
})
document.getElementById('lineHeight').addEventListener('input',e=>{
  updateElement('lineHeight',Number(e.target.value))
})
document.getElementById('textAlign').addEventListener('change',e=>{
  updateElement('align',e.target.value)
  selectById(state.selected)
})
document.getElementById('textTransform').addEventListener('change',e=>{updateElement('transform',e.target.value)})
document.getElementById('textDecoration').addEventListener('change',e=>{updateElement('decoration',e.target.value)})
document.getElementById('textOffset').addEventListener('input',e=>{updateElement('offset',Number(e.target.value))})
document.getElementById('textSide').addEventListener('change',e=>{
  if(!state.selected)return
  saveState()
  const el=state.elements.find(x=>x.id===state.selected)
  if(!el||el.type!=='textonpath')return
  el.side=e.target.value
  render()
})
document.getElementById('boldBtn').onclick=()=>{
  if(!state.selected)return
  saveState()
  const el=state.elements.find(x=>x.id===state.selected)
  if(!el)return
  el.bold=!el.bold
  document.getElementById('boldBtn').style.fontWeight=el.bold?'bold':'normal'
  render()
}
document.getElementById('italicBtn').onclick=()=>{
  if(!state.selected)return
  saveState()
  const el=state.elements.find(x=>x.id===state.selected)
  if(!el)return
  el.italic=!el.italic
  document.getElementById('italicBtn').style.fontStyle=el.italic?'italic':'normal'
  render()
}
document.getElementById('svgRoot').addEventListener('click',()=>{
  if (attaching) {
    attaching = false
    document.body.style.cursor = 'default'
  }
  if (state.selected !== null) {
    state.selected = null
    renderLayers()
  }
})
document.getElementById('attachBtn').onclick = () => {
  attaching = true
  document.body.style.cursor = 'crosshair'
}
document.getElementById('detachBtn').onclick = () => {
  if (!state.selected) return
  saveState()
  const el = state.elements.find(x=>x.id===state.selected)
  if (el && el.type==='textonpath' && el.shapeId) {
    el.shapeId = null
    el.cx = 260
    el.cy = 260
    el.rotation = 0
    el.radius = unitToPx(3.8, 'cm')
    render()
    selectById(state.selected)
  }
}
function prepareSvgForDownload() {
  let svg = document.getElementById('svgRoot').cloneNode(true)
  svg.querySelector('#gridGroup').remove()
  svg.querySelector('#watermarkGroup')?.remove()
  const bg = document.createElementNS('http://www.w3.org/2000/svg', 'rect')
  bg.setAttribute('x', fullMinX)
  bg.setAttribute('y', fullMinY)
  bg.setAttribute('width', fullSize)
  bg.setAttribute('height', fullSize)
  bg.setAttribute('fill', 'white')
  svg.insertBefore(bg, svg.firstChild)
  svg.setAttribute('viewBox', `${fullMinX} ${fullMinY} ${fullSize} ${fullSize}`)
  // Add style for remixicon to make icons visible in downloaded SVG
  const style = document.createElementNS('http://www.w3.org/2000/svg', 'style')
  style.textContent = `
    @font-face {
      font-family: "remixicon";
      src: url('https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.eot?t=1721911772402'); /* IE9*/
      src: url('https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.eot?t=1721911772402#iefix') format('embedded-opentype'), /* IE6-IE8 */
      url('https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.woff2?t=1721911772402') format('woff2'),
      url('https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.woff?t=1721911772402') format('woff'),
      url('https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.ttf?t=1721911772402') format('truetype'), /* chrome, firefox, opera, Safari, Android, iOS 4.2+*/
      url('https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.svg?t=1721911772402#remixicon') format('svg'); /* iOS 4.1- */
      font-weight: normal;
      font-style: normal;
      font-display: block;
    }
    [class^="ri-"]:before, [class*=" ri-"]:before {
      font-family: 'remixicon' !important;
      font-style: normal;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }
  `
  svg.querySelector('#defs').appendChild(style)
  return svg
}
function updateTotal() {
  const type = document.getElementById('productType').value
  let amount = type === 'design' ? 52.05 : 105
  document.getElementById('totalAmount').textContent = `Total: ${amount} AED`
}
function showPaymentModal(format) {
  pendingDownload = format
  paymentModal.classList.add('show')
  const productSelect = document.getElementById('productType')
  if (format === 'print') {
    productSelect.value = 'design_stamp'
  } else {
    productSelect.value = 'design'
  }
  updateTotal()
  showPaymentForm(document.getElementById('paymentMethod').value)
  validateForm()
}
function showPaymentForm(method) {
  document.querySelectorAll('.payment-form').forEach(form => form.classList.remove('active'))
  const form = document.getElementById(method + 'Form')
  if (form) form.classList.add('active')
  validateForm()
}
function formatCardNumber(input) {
  let val = input.value.replace(/\D/g, '')
  val = val.replace(/(\d{4})(?=\d)/g, '$1 ')
  input.value = val.substring(0, 19)
}
function formatExpiry(input) {
  let val = input.value.replace(/\D/g, '')
  if (val.length > 2) val = val.substring(0,2) + '/' + val.substring(2)
  input.value = val.substring(0,5)
}
function validateForm() {
  const method = document.getElementById('paymentMethod').value
  let valid = true
  // Reset all error messages
  document.querySelectorAll('.error-message').forEach(el => el.style.display = 'none')
  if (method === 'credit-card') {
    const cardNum = document.getElementById('cardNumber').value.replace(/\s/g, '')
    const cardName = document.getElementById('cardName').value.trim()
    const expiry = document.getElementById('expiry').value
    const cvv = document.getElementById('cvv').value
    if (!(/^\d{16}$/.test(cardNum))) {
      document.getElementById('cardNumberError').style.display = 'block'
      valid = false
    }
    if (cardName === '') {
      document.getElementById('cardNameError').style.display = 'block'
      valid = false
    }
    const expiryMatch = expiry.match(/^(0[1-9]|1[0-2])\/\d{2}$/)
    let isFuture = false
    if (expiryMatch) {
      const [mm, yy] = expiry.split('/').map(Number)
      const now = new Date()
      const curYear = now.getFullYear() % 100
      const curMonth = now.getMonth() + 1
      isFuture = (yy > curYear) || (yy === curYear && mm >= curMonth)
    }
    if (!expiryMatch || !isFuture) {
      document.getElementById('expiryError').style.display = 'block'
      valid = false
    }
    if (!(/^\d{3,4}$/.test(cvv))) {
      document.getElementById('cvvError').style.display = 'block'
      valid = false
    }
  } else if (method === 'upi') {
    const upi = document.getElementById('upiId').value
    if (!(/^[a-zA-Z0-9.-]{2,256}@[a-zA-Z][a-zA-Z]{2,64}$/.test(upi))) {
      document.getElementById('upiIdError').style.display = 'block'
      valid = false
    }
  } else if (method === 'paypal') {
    const email = document.getElementById('paypalEmail').value
    if (!(/^\S+@\S+\.\S+$/.test(email))) {
      document.getElementById('paypalEmailError').style.display = 'block'
      valid = false
    }
  }
  document.getElementById('payNow').disabled = !valid
  return valid
}

function generateInvoice() {
  const productType = document.getElementById('productType').value
  const paymentMethod = document.getElementById('paymentMethod').value
  const total = productType === 'design' ? '52.05AED' : '105 AED'
  const productName = productType === 'design' ? 'Only Stamp Design' : 'Design and Stamp'
  const date = new Date().toLocaleString()
  const invoiceNumber = Math.floor(Math.random() * 1000000).toString().padStart(6, '0')
 
  let payerDetails = ''
  if (paymentMethod === 'credit-card') {
    payerDetails = `Card Holder: ${document.getElementById('cardName').value || 'N/A'}\nCard Number: **** **** **** ${document.getElementById('cardNumber').value.slice(-4) || 'N/A'}`
  } else if (paymentMethod === 'upi') {
    payerDetails = `UPI ID: ${document.getElementById('upiId').value || 'N/A'}`
  } else if (paymentMethod === 'paypal') {
    payerDetails = `PayPal Email: ${document.getElementById('paypalEmail').value || 'N/A'}`
  }
  const invoiceContent = `
Invoice Number: ${invoiceNumber}
Date: ${date}
Product: ${productName}
Total Amount: ${total} (including 2.50%, 5% VAT)
Payment Method: ${paymentMethod.charAt(0).toUpperCase() + paymentMethod.slice(1)}
Payer Details:
${payerDetails}
Thank you for your purchase!
Pixel Stamp Maker
  `.trim();
  const blob = new Blob([invoiceContent], { type: 'text/plain' })
  const link = document.createElement('a')
  link.href = URL.createObjectURL(blob)
  link.download = `invoice_${invoiceNumber}.txt`
  link.click()
}
function simulatePayment() {
  if (!validateForm()) return; // Double-check validation
  const method = document.getElementById('paymentMethod').value
  if (method === 'paypal') {
    alert('Redirecting to PayPal... (simulated)')
    // Optionally: window.open('https://www.paypal.com/signin', '_blank')
  }
  paymentModal.classList.remove('show')
  successModal.classList.add('show')
  generateInvoice()
  setTimeout(() => {
    successModal.classList.remove('show')
    if (pendingDownload === 'print') {
      window.print()
    } else {
      handleDownload(pendingDownload)
    }
    pendingDownload = null
  }, 2000)
}
function handleDownload(format) {
  const svg = prepareSvgForDownload()
  const svgString = new XMLSerializer().serializeToString(svg)
  const link = document.createElement('a')
  link.classList.add('download-animation')
  if (format === 'svg') {
    link.href = 'data:image/svg+xml;base64,' + btoa(unescape(encodeURIComponent(svgString)))
    link.download = 'stamp.svg'
    link.click()
  } else {
    const canvas = document.createElement('canvas')
    canvas.width = fullSize
    canvas.height = fullSize
    const ctx = canvas.getContext('2d')
    const img = new Image()
    img.onload = () => {
      ctx.drawImage(img, 0, 0, fullSize, fullSize)
      link.href = canvas.toDataURL(`image/${format}`, format === 'jpeg' ? 1.0 : undefined)
      link.download = `stamp.${format}`
      link.click()
    }
    img.src = 'data:image/svg+xml;base64,' + btoa(unescape(encodeURIComponent(svgString)))
  }
}
document.getElementById('downloadPNG').onclick = () => showPaymentModal('png')
document.getElementById('downloadJPEG').onclick = () => showPaymentModal('jpeg')
document.getElementById('downloadSVG').onclick = () => showPaymentModal('svg') 

document.getElementById('closePaymentModal').onclick = () => {
  paymentModal.classList.remove('show')
  pendingDownload = null
}
document.getElementById('cancelPayment').onclick = () => {
  paymentModal.classList.remove('show')
  pendingDownload = null
}
document.getElementById('payNow').onclick = simulatePayment
document.getElementById('paymentMethod').onchange = e => {
  showPaymentForm(e.target.value)
  validateForm()
}
document.getElementById('productType').onchange = updateTotal
paymentModal.onclick = e => {
  if (e.target === paymentModal) {
    paymentModal.classList.remove('show')
    pendingDownload = null
  }
}

newStamp()
updateViewBox()