const { src, dest, parallel } = require('gulp');
const cleanCSS = require('gulp-clean-css');
const package = require('./package.json');
const uglify = require('gulp-uglify');
const rename = require('gulp-rename');
const fs = require('fs');
const path = require('path');

// Get Plugin Version from `package.json`
const pluginVersion = package.version;

async function deleteMinFiles() {
	// Delete CSS min files
	fs.readdir('./assets/css/', (err, files) => {
		if (err) return;
		files.forEach(file => {
			if (file.endsWith('.min.css')) {
				fs.unlinkSync(path.join('./assets/css/', file));
			}
		});
	});

	// Delete JS min files
	fs.readdir('./assets/js/', (err, files) => {
		if (err) return;
		files.forEach(file => {
			if (file.endsWith('.min.js')) {
				fs.unlinkSync(path.join('./assets/js/', file));
			}
		});
	});
}

function minifyCss() {
	return src(['assets/css/src/**/*.css', '!assets/css/src/**/*.min.css'])
		.pipe(cleanCSS({ compatibility: 'ie8' }))
		.pipe(rename(function (file) {
			const isAdminFile = file.dirname.includes('admin');

			if (!isAdminFile) {
				// Add version to regular frontend files
				file.basename += '-' + pluginVersion;
			}

			file.extname = '.min.css';
		}))
		.pipe(dest('./assets/css'));
}

function minifyJs() {
	return src(['assets/js/src/**/*.js', '!assets/js/src/**/*.min.js'])
		.pipe(uglify())
		.pipe(rename(function (file) {
			const isAdminFile = file.dirname.includes('admin');

			if (!isAdminFile) {
				// Add version to regular frontend files
				file.basename += '-' + pluginVersion;
			}

			file.extname = '.min.js';
		}))
		.pipe(dest('./assets/js'));
}

exports.build = parallel(deleteMinFiles, minifyCss, minifyJs);
