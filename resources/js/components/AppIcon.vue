<script>
import { defineComponent, h } from 'vue';

const icons = {
    user: [
        h('path', { d: 'M20 21a8 8 0 1 0-16 0', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round' }),
        h('circle', { cx: '12', cy: '7', r: '4', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8' }),
    ],
    briefcase: [
        h('rect', { x: '3', y: '7', width: '18', height: '12', rx: '2', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8' }),
        h('path', { d: 'M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round' }),
        h('path', { d: 'M3 12h18', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8' }),
    ],
    school: [
        h('path', { d: 'M3 9l9-5 9 5-9 5-9-5Z', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linejoin': 'round' }),
        h('path', { d: 'M7 11v4c0 1.7 2.2 3 5 3s5-1.3 5-3v-4', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round' }),
    ],
    folder: [
        h('path', { d: 'M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linejoin': 'round' }),
    ],
    mail: [
        h('rect', { x: '3', y: '5', width: '18', height: '14', rx: '2', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8' }),
        h('path', { d: 'm4 7 8 6 8-6', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }),
    ],
    phone: [
        h('path', { d: 'M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.4 19.4 0 0 1-6-6 19.8 19.8 0 0 1-3-8.7A2 2 0 0 1 4.2 2h3a2 2 0 0 1 2 1.7l.5 3a2 2 0 0 1-.6 1.8L7.8 9.8a16 16 0 0 0 6.4 6.4l1.3-1.3a2 2 0 0 1 1.8-.6l3 .5A2 2 0 0 1 22 16.9Z', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }),
    ],
    pin: [
        h('path', { d: 'M12 21s-6-5.4-6-11a6 6 0 0 1 12 0c0 5.6-6 11-6 11Z', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linejoin': 'round' }),
        h('circle', { cx: '12', cy: '10', r: '2.5', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8' }),
    ],
    github: [
        h('path', { d: 'M9 19c-5 1.5-5-2.5-7-3m14 6v-3.9a3.4 3.4 0 0 0-.9-2.6c3-.3 6.1-1.5 6.1-6.7A5.2 5.2 0 0 0 20 5.2 4.8 4.8 0 0 0 19.9 2S18.7 1.7 16 3.5a13.4 13.4 0 0 0-7 0C6.3 1.7 5.1 2 5.1 2A4.8 4.8 0 0 0 5 5.2a5.2 5.2 0 0 0-1.3 3.6c0 5.2 3.1 6.4 6.1 6.7a3.4 3.4 0 0 0-.9 2.6V22', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.7', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }),
    ],
    linkedin: [
        h('path', { d: 'M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6ZM2 9h4v12H2ZM4 5a2 2 0 1 1 0-4 2 2 0 0 1 0 4Z', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.7', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }),
    ],
    instagram: [
        h('rect', { x: '3', y: '3', width: '18', height: '18', rx: '5', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.7' }),
        h('circle', { cx: '12', cy: '12', r: '4', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.7' }),
        h('circle', { cx: '17.5', cy: '6.5', r: '1', fill: 'currentColor' }),
    ],
    whatsapp: [
        h('path', { d: 'M2.3 21.7l1.78-4.42a9.8 9.8 0 1 1 3.52 3.17L2.3 21.7Z', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.7', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }),
        h('path', { d: 'M8.7 8c.27-.54.54-.54.95-.54h.68c.27 0 .54.14.68.54l.81 1.89c.14.27.14.54 0 .81l-.54.68c-.14.27-.14.54 0 .81.54 1.08 1.49 2.03 2.57 2.57.27.14.54.14.81 0l.68-.54c.27-.14.54-.14.81 0l1.89.81c.41.14.54.41.54.68v.68c0 .41 0 .68-.54.95-.68.41-1.76.54-3.11.14-2.57-.81-5-3.24-5.81-5.81-.41-1.35-.27-2.43.14-3.11Z', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.6', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }),
    ],
    code: [
        h('path', { d: 'm9 18-6-6 6-6M15 6l6 6-6 6M14 4l-4 16', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }),
    ],
    app: [
        h('rect', { x: '7', y: '3', width: '10', height: '18', rx: '2', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8' }),
        h('path', { d: 'M11 6h2M10 17h4', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round' }),
    ],
    palette: [
        h('circle', { cx: '12', cy: '12', r: '9', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8' }),
        h('path', { d: 'M12 7v10M7 12h10', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round' }),
        h('circle', { cx: '12', cy: '12', r: '2', fill: 'currentColor' }),
    ],
    rocket: [
        h('path', { d: 'M5 19c2-1 3.5-2.5 4.5-4.5M15 9l-6 6M14 4c3.5 0 6 2.5 6 6-2 1-4.2 1.3-6 1l-1 1c.3 1.8 0 4-1 6-3.5 0-6-2.5-6-6 2-1 4.2-1.3 6-1l1-1c-.3-1.8 0-4 1-6Z', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }),
    ],
    calendar: [
        h('rect', { x: '3', y: '5', width: '18', height: '16', rx: '2', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8' }),
        h('path', { d: 'M8 3v4M16 3v4M3 10h18', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round' }),
    ],
    users: [
        h('path', { d: 'M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round' }),
        h('circle', { cx: '10', cy: '7', r: '3', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8' }),
        h('path', { d: 'M20 21v-2a4 4 0 0 0-3-3.87M16 4.13a3 3 0 0 1 0 5.74', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round' }),
    ],
    download: [
        h('path', { d: 'M12 3v12', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round' }),
        h('path', { d: 'm7 10 5 5 5-5', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }),
        h('path', { d: 'M5 21h14', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round' }),
    ],
    database: [
        h('ellipse', { cx: '12', cy: '5', rx: '8', ry: '3', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8' }),
        h('path', { d: 'M4 5v6c0 1.66 3.58 3 8 3s8-1.34 8-3V5', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8' }),
        h('path', { d: 'M4 11v6c0 1.66 3.58 3 8 3s8-1.34 8-3v-6', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8' }),
    ],
    layers: [
        h('path', { d: 'm12 3 9 4.5-9 4.5-9-4.5L12 3Z', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linejoin': 'round' }),
        h('path', { d: 'm3 12 9 4.5 9-4.5M3 16.5 12 21l9-4.5', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }),
    ],
    sparkles: [
        h('path', { d: 'm12 3 1.9 4.6L18.5 9.5l-4.6 1.9L12 16l-1.9-4.6L5.5 9.5l4.6-1.9L12 3Z', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linejoin': 'round' }),
        h('path', { d: 'M19 15v4M17 17h4M5 16v3M3.5 17.5h3', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round' }),
    ],
    dots: [
        h('circle', { cx: '12', cy: '5', r: '1.6', fill: 'currentColor' }),
        h('circle', { cx: '12', cy: '12', r: '1.6', fill: 'currentColor' }),
        h('circle', { cx: '12', cy: '19', r: '1.6', fill: 'currentColor' }),
    ],
    close: [
        h('path', { d: 'M18 6 6 18M6 6l12 12', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round' }),
    ],
    doc: [
        h('path', { d: 'M7 3.5h7l4 4V20a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 6 20V5A1.5 1.5 0 0 1 7.5 3.5Z', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linejoin': 'round' }),
        h('path', { d: 'M14 3.5V8h4M9 12h6M9 16h6', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }),
    ],
    clock: [
        h('circle', { cx: '12', cy: '12', r: '8.5', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8' }),
        h('path', { d: 'M12 7.5V12l3 1.8', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }),
    ],
    search: [
        h('circle', { cx: '11', cy: '11', r: '6.5', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8' }),
        h('path', { d: 'm16 16 4.5 4.5', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round' }),
    ],
    'arrow-left': [
        h('path', { d: 'M19 12H5M11 6l-6 6 6 6', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }),
    ],
    'arrow-right': [
        h('path', { d: 'M5 12h14M13 6l6 6-6 6', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }),
    ],
};

export default defineComponent({
    name: 'AppIcon',
    props: {
        name: { type: String, required: true },
        class: { type: String, default: '' },
    },
    setup(props) {
        return () => h(
            'svg',
            { viewBox: '0 0 24 24', fill: 'none', xmlns: 'http://www.w3.org/2000/svg', class: props.class, 'aria-hidden': 'true' },
            icons[props.name] ?? icons.user,
        );
    },
});
</script>
