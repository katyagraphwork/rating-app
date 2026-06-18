module.exports = {
  publicPath: process.env.NODE_ENV === 'production'
    ? '/rating-app/'
    : '/',
  lintOnSave: false
}