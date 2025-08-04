import * as dartSass from 'sass';
import gulpSass from 'gulp-sass';
const sass = gulpSass(dartSass);

import gulp from 'gulp';
import gulpAutoPref from 'gulp-autoprefixer';
import sourcemaps from 'gulp-sourcemaps';
import rename from 'gulp-rename';
import gulpIf from 'gulp-if';
import changed, { compareContents } from "gulp-changed";
import debug from "gulp-debug";

import browserSync from 'browser-sync';
const server = browserSync.create();

const basePath = 'bitrix/templates/default/';

const paths = {
    styles: {
        // Путь к основной папке с партиалами
        partials: ['node_modules'],
        // Путь к основной index.scss
        css: [
            basePath + 'css/**/*.scss'
        ],
    },
    componentStyles: {
        // Путь к основной папке с партиалами
        partials: [basePath + 'css/scss', 'node_modules'],
        // Путь к папке шаблона сайта
        css: [
            basePath + 'components/bitrix/**/*.scss'
        ]

    }
}

const settings = {
    autoPref: [
        "last 15 versions",
        "not dead"
    ],
    debug: { title: 'Created: ' },
    changed: {
        options: {
            extension: '.css',
            hasChanged: compareContents,
        },
    }
}

export function serve(done) {
    server.init({
        proxy: 'http://nginx', // docker image with php
        open: false, // or true
        port: 5173,
        ui: {
            port: 5174,
        }
    });
    done();
}

// Универсальная функция для компиляции SCSS
function compileStyles(src, options = {}) {
    const { isMinified = false, loadPaths = [] } = options;

    return gulp
        .src(src, { base: './' })
        .pipe(changed((file) => file.base, settings.changed.options))
        .pipe(sourcemaps.init())
        .pipe(
            sass({
                loadPaths,
                style: isMinified ? 'compressed' : 'expanded',
            }).on('error', sass.logError)
        )
        .pipe(gulpAutoPref(settings.autoPref))
        .pipe(gulpIf(isMinified, rename({ suffix: '.min' })))
        .pipe(debug(settings.debug))
        .pipe(sourcemaps.write('.', { sourceRoot: './' }))
        .pipe(gulp.dest((file) => file.base))
        .pipe(server.stream());
}

export function styles(done) {
    // Обычные стили
    compileStyles(paths.styles.css, { loadPaths: paths.styles.partials });
    // Минифицированные стили
    compileStyles(paths.styles.css, { loadPaths: paths.styles.partials, isMinified: true });

    done();
};

export function componentStyles(done) {
    // Обычные стили компонентов
    compileStyles(paths.componentStyles.css, { loadPaths: paths.componentStyles.partials });
    // Минифицированные стили компонентов
    compileStyles(paths.componentStyles.css, {
        isMinified: true,
        loadPaths: paths.componentStyles.partials
    });

    done();
};

export function watch() {
    gulp.watch(paths.styles.css, styles)
        .on('change', (path, stats) => { console.log(`File ${path} was changed`); })
        .on('add', (path, stats) => { console.log(`File ${path} was added`); })
        .on('unlink', (path, stats) => { console.log(`File ${path} was removed`); });

    gulp.watch(paths.componentStyles.css, componentStyles)
        .on('change', (path, stats) => { console.log(`File ${path} was changed`); })
        .on('add', (path, stats) => { console.log(`File ${path} was added`); })
        .on('unlink', (path, stats) => { console.log(`File ${path} was removed`); });;
};


// Создаем задачу по умолчанию
export default gulp.series(styles, componentStyles, serve, watch);