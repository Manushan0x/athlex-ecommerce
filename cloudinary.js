
// CONFIG
const CLOUDINARY_CLOUD  = 'dm7kpl8ii';  
const CLOUDINARY_FOLDER = 'athlex/products';
// ─────────────────────────────────────────────────────────────────

const _cloudinaryBase = `https://res.cloudinary.com/${CLOUDINARY_CLOUD}/image/upload`;


function cdnUrl(imageField, w = 600, h = 600, crop = 'pad', gravity = 'auto') {
  if (!imageField) return imageField;

  
  if (imageField.includes('res.cloudinary.com')) {
    
    const match = imageField.match(/\/upload\/(?:v\d+\/)?(.+)$/);
    if (match) {
      const publicId = match[1].replace(/\.[a-z]+$/i, ''); 
      const transform = `c_${crop},g_${gravity},w_${w},h_${h},q_auto,f_auto,dpr_auto`;
      return `${_cloudinaryBase}/${transform}/${publicId}`;
    }
    return imageField;
  }

  // return original local path unchanged
  if (CLOUDINARY_CLOUD === 'YOUR_CLOUD_NAME') return imageField;

 
  const basename  = imageField.replace(/^.*[\/\\]/, '').replace(/\.(jpg|jpeg|png|webp|gif)$/i, '').replace(/\s+/g, '_');
  const publicId  = `${CLOUDINARY_FOLDER}/${basename}`;
  const transform = `c_${crop},g_${gravity},w_${w},h_${h},q_auto,f_auto,dpr_auto`;

  return `${_cloudinaryBase}/${transform}/${publicId}`;
}


function cdnThumb(imageField, size = 72) {
  return cdnUrl(imageField, size, size, 'fill', 'auto');
}


function cdnCard(imageField, w = 400, h = 400) {
  return cdnUrl(imageField, w, h, 'pad', 'auto');
}
