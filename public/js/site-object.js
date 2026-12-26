/**
 * Objek keramik 3D yang bisa berubah bentuk. Semua bentuk memakai kisi (u, v)
 * yang sama, sehingga GPU cukup mencampur dua set titik untuk bermetamorfosis.
 */
const SEGMENTS_U = 160;
const SEGMENTS_V = 72;
const TAU = Math.PI * 2;

const around = (radius, height, u) => [Math.cos(u) * radius, height, Math.sin(u) * radius];

const shapes = {
    ring: {
        tilt: [1.02, 0.42],
        point: (u, v) => around(0.63 + 0.33 * Math.cos(v - Math.PI / 2), 0.33 * Math.sin(v - Math.PI / 2), u),
    },
    pebble: {
        tilt: [0.3, -0.3],
        point: (u, v) => {
            if (v > Math.PI) {
                return around(0.002, 0.66 * Math.cos(v - Math.PI), u);
            }

            const latitude = v - Math.PI / 2;
            const radius = 0.94 * Math.cos(latitude) * (1 + 0.07 * Math.cos(2 * u + 0.6));

            return around(radius, 0.66 * Math.sin(latitude) + 0.09 * radius * Math.cos(u), u);
        },
    },
    blossom: {
        tilt: [1.0, -0.3],
        point: (u, v) => {
            const petal = Math.cos(7 * u);
            const tube = 0.32 + 0.055 * petal;

            return around(0.56 + 0.06 * petal + tube * Math.cos(v - Math.PI / 2), tube * Math.sin(v - Math.PI / 2), u);
        },
    },
    ribbon: {
        tilt: [0.95, 0.5],
        point: (u, v) => {
            const angle = v - Math.PI / 2;
            const wide = 0.29 * Math.cos(angle);
            const thin = 0.135 * Math.sin(angle);
            const twist = u * 1.5 + Math.PI / 2;

            return around(0.67 + wide * Math.cos(twist) - thin * Math.sin(twist), wide * Math.sin(twist) + thin * Math.cos(twist), u);
        },
    },
    bowl: {
        tilt: [0.5, 0.2],
        point: (u, v) => {
            const inside = v > Math.PI;
            const along = inside ? 2 - v / Math.PI : v / Math.PI;
            const wall = inside ? 0.085 * Math.sqrt(Math.max(1 - along, 0)) : 0;
            const radius = 0.96 * Math.pow(Math.sin(along * Math.PI / 2), 0.8);

            return around(Math.max(radius - wall, 0.002), -0.5 + 0.92 * Math.pow(along, 2.1) + wall, u);
        },
    },
};

// Pita berputar satu setengah kali: potongan elipsnya simetris, jadi ujung u bertemu setelah setengah putaran v.
const buildGeometry = (point) => {
    const columns = SEGMENTS_U + 1;
    const rows = SEGMENTS_V + 1;
    const data = new Float32Array(columns * rows * 6);
    const step = 0.004;
    let offset = 0;

    for (let row = 0; row < rows; row += 1) {
        for (let column = 0; column < columns; column += 1) {
            const u = (column / SEGMENTS_U) * TAU;
            const v = (row / SEGMENTS_V) * TAU;
            const low = Math.max(v - step, v > Math.PI ? Math.PI + 1e-5 : 0);
            const high = Math.min(v + step, v > Math.PI ? TAU : Math.PI);
            const position = point(u, v);
            const [u0, u1, v0, v1] = [point(u - step, v), point(u + step, v), point(u, low), point(u, high)];
            const du = u1.map((value, index) => value - u0[index]);
            const dv = v1.map((value, index) => value - v0[index]);
            const normal = [
                dv[1] * du[2] - dv[2] * du[1],
                dv[2] * du[0] - dv[0] * du[2],
                dv[0] * du[1] - dv[1] * du[0],
            ];
            const length = Math.hypot(...normal);

            data.set(position, offset);
            data.set(length > 1e-9 ? normal.map((value) => value / length) : [0, Math.sign(position[1]) || 1, 0], offset + 3);
            offset += 6;
        }
    }

    return data;
};

const buildIndices = () => {
    const indices = new Uint16Array(SEGMENTS_U * SEGMENTS_V * 6);
    let offset = 0;

    for (let row = 0; row < SEGMENTS_V; row += 1) {
        for (let column = 0; column < SEGMENTS_U; column += 1) {
            const a = row * (SEGMENTS_U + 1) + column;
            const b = a + SEGMENTS_U + 1;

            indices.set([a, b, a + 1, a + 1, b, b + 1], offset);
            offset += 6;
        }
    }

    return indices;
};

const vertexSource = `
attribute vec3 aFromPosition, aFromNormal, aToPosition, aToNormal;
uniform float uMorph;
uniform mat3 uRotation;
uniform vec2 uCenter, uSize;
varying vec3 vNormal, vPosition;
void main() {
    vec3 position = uRotation * mix(aFromPosition, aToPosition, uMorph);
    vNormal = uRotation * (mix(aFromNormal, aToNormal, uMorph) + vec3(1e-5));
    vPosition = position;
    float w = 1.0 - position.z * .2;
    gl_Position = vec4(position.xy * uSize + uCenter * w, -position.z * .4 * w, w);
}`;

const fragmentSource = `
precision highp float;
uniform vec3 uTint;
varying vec3 vNormal, vPosition;
float panel(vec2 point, vec2 center, vec2 size, float blur) {
    vec2 distance = abs(point - center) - size;
    return smoothstep(blur, -blur, max(distance.x, distance.y));
}
vec3 studio(vec3 ray) {
    vec3 light = mix(vec3(.16, .13, .12), vec3(.62, .68, .72), smoothstep(-.7, .9, ray.y));
    float above = step(.02, ray.y);
    light += above * panel(ray.xz / max(ray.y, .02), vec2(-.55, .45), vec2(.62, .42), .1) * 2.3;
    float side = step(.02, ray.x);
    light += side * panel(ray.yz / max(ray.x, .02), vec2(.1, .15), vec2(1.0, .16), .08) * 1.1;
    return light;
}
void main() {
    vec3 normal = normalize(vNormal);
    vec3 view = normalize(vec3(-vPosition.xy * .2, 1.0));
    if (dot(normal, view) < 0.0) normal = -normal;
    float facing = clamp(dot(normal, view), 0.0, 1.0);
    vec3 key = normalize(vec3(-.5, .85, .5));
    float wrap = clamp((dot(normal, key) + .45) / 1.45, 0.0, 1.0);
    vec3 base = uTint * uTint;
    vec3 shade = base * mix(vec3(.52, .43, .42), vec3(1.14, 1.12, 1.08), wrap * wrap);
    shade += base * base * .3 * (1.0 - wrap);
    float fresnel = .045 + .75 * pow(1.0 - facing, 4.5);
    vec3 color = mix(shade, studio(reflect(-view, normal)), fresnel);
    color += studio(reflect(-view, normal)) * .035;
    gl_FragColor = vec4(sqrt(clamp(color, 0.0, 1.0)), 1.0);
}`;

const compile = (gl, type, source) => {
    const shader = gl.createShader(type);
    gl.shaderSource(shader, source);
    gl.compileShader(shader);

    return shader;
};

export const createSiteObject = (canvas) => {
    const gl = canvas.getContext('webgl', { alpha: true, antialias: true, premultipliedAlpha: true });

    if (!gl) {
        return null;
    }

    const program = gl.createProgram();
    gl.attachShader(program, compile(gl, gl.VERTEX_SHADER, vertexSource));
    gl.attachShader(program, compile(gl, gl.FRAGMENT_SHADER, fragmentSource));
    gl.linkProgram(program);

    if (!gl.getProgramParameter(program, gl.LINK_STATUS)) {
        return null;
    }

    gl.useProgram(program);
    gl.enable(gl.DEPTH_TEST);

    const buffers = Object.fromEntries(Object.entries(shapes).map(([name, shape]) => {
        const buffer = gl.createBuffer();
        gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
        gl.bufferData(gl.ARRAY_BUFFER, buildGeometry(shape.point), gl.STATIC_DRAW);

        return [name, buffer];
    }));
    const indices = buildIndices();
    gl.bindBuffer(gl.ELEMENT_ARRAY_BUFFER, gl.createBuffer());
    gl.bufferData(gl.ELEMENT_ARRAY_BUFFER, indices, gl.STATIC_DRAW);

    const uniforms = Object.fromEntries(['uMorph', 'uRotation', 'uCenter', 'uSize', 'uTint']
        .map((name) => [name, gl.getUniformLocation(program, name)]));

    const bindShape = (name, prefix) => {
        gl.bindBuffer(gl.ARRAY_BUFFER, buffers[name]);
        [['Position', 0], ['Normal', 12]].forEach(([suffix, start]) => {
            const location = gl.getAttribLocation(program, `a${prefix}${suffix}`);
            gl.enableVertexAttribArray(location);
            gl.vertexAttribPointer(location, 3, gl.FLOAT, false, 24, start);
        });
    };

    let quality = 1;

    return {
        reduceQuality() {
            if (quality > 0.4) {
                quality *= 0.75;
                this.resize();
            }
        },
        resize() {
            const ratio = Math.min(window.devicePixelRatio || 1, 1.75) * quality;
            canvas.width = Math.round(canvas.clientWidth * ratio);
            canvas.height = Math.round(canvas.clientHeight * ratio);
            gl.viewport(0, 0, canvas.width, canvas.height);
        },
        draw({ from, to, morph, x, y, size, tint, spin, leanX, leanY }) {
            const width = canvas.clientWidth;
            const height = canvas.clientHeight;
            gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);

            if (x + size < 0 || x - size > width || y + size < 0 || y - size > height) {
                return;
            }

            const mix = (a, b) => a + (b - a) * morph;
            const tiltX = mix(shapes[from].tilt[0], shapes[to].tilt[0]) + leanX;
            const tiltZ = mix(shapes[from].tilt[1], shapes[to].tilt[1]) + leanY;
            const [cx, sx, cy, sy, cz, sz] = [Math.cos(tiltX), Math.sin(tiltX), Math.cos(spin), Math.sin(spin), Math.cos(tiltZ), Math.sin(tiltZ)];

            bindShape(from, 'From');
            bindShape(to, 'To');
            gl.uniform1f(uniforms.uMorph, morph);
            // Rz(tiltZ) * Rx(tiltX) * Ry(spin), urutan kolom.
            gl.uniformMatrix3fv(uniforms.uRotation, false, [
                cz * cy - sz * sx * sy, sz * cy + cz * sx * sy, -cx * sy,
                -sz * cx, cz * cx, sx,
                cz * sy + sz * sx * cy, sz * sy - cz * sx * cy, cx * cy,
            ]);
            gl.uniform2f(uniforms.uCenter, (x / width) * 2 - 1, 1 - (y / height) * 2);
            gl.uniform2f(uniforms.uSize, size / width, size / height);
            gl.uniform3f(uniforms.uTint, tint[0] / 255, tint[1] / 255, tint[2] / 255);
            gl.drawElements(gl.TRIANGLES, indices.length, gl.UNSIGNED_SHORT, 0);
        },
    };
};
