/**
 * عمليات الإضافة والتعديل والحذف باستخدام Axios و SweetAlert2
 * المسار: public/js/crud.js
 * ملاحظة: دوال PUT بدها كائن عادي { } وليس FormData
 */

// لغة الصفحة من وسم <html lang>
const isArabic = document.documentElement.lang === 'ar';
const t = (ar, en) => (isArabic ? ar : en);

// إضافة وتفريغ النموذج
function store(url, data) {
    axios.post(url, data)
        .then((response) => {
            showMessage(response.data);
            clearForm();
        })
        .catch(showFail);
}

// إضافة جزئية (نفس سلوك store، باقية لنفس أسلوب الاستدعاء)
function storepart(url, data) {
    store(url, data);
}

// إضافة مع ملفات/صور ثم التحويل للرابط الراجع من السيرفر
function storeRoute(url, data) {
    axios.post(url, data, { headers: { 'Content-Type': 'multipart/form-data' } })
        .then((response) => (window.location = response.data.redirect))
        .catch(showFail);
}

// إضافة ثم التحويل لرابط محدد
function storeRedirect(url, data, redirectUrl) {
    axios.post(url, data)
        .then(() => {
            if (redirectUrl != null) window.location.href = redirectUrl;
        })
        .catch(showFail);
}

// تعديل ثم التحويل لرابط محدد
function update(url, data, redirectUrl) {
    axios.put(url, data)
        .then(() => {
            if (redirectUrl != null) window.location.href = redirectUrl;
        })
        .catch(showFail);
}

// تعديل ثم التحويل للرابط الراجع من السيرفر
function updateRoute(url, data) {
    axios.put(url, data)
        .then((response) => (window.location = response.data.redirect))
        .catch(showFail);
}

// تعديل ثم إعادة تحميل الصفحة
function updateReload(url, data) {
    axios.put(url, data)
        .then(() => location.reload())
        .catch(showFail);
}

// تعديل بـ POST (للصور) ثم إعادة تحميل الصفحة
function updatePage(url, data) {
    axios.post(url, data)
        .then(() => location.reload())
        .catch(showFail);
}

// رسالة تأكيد الحذف
function confirmDestroy(url, td) {
    Swal.fire({
        title: t('هل أنت متأكد من عملية الحذف؟', 'Are you sure?'),
        text: t('لا يمكن التراجع عن عملية الحذف', 'This cannot be undone'),
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: t('نعم', 'Yes'),
        cancelButtonText: t('لا', 'No'),
    }).then((result) => {
        if (result.isConfirmed) destroy(url, td);
    });
}

// الحذف الفعلي وإزالة الصف من الجدول
function destroy(url, td) {
    axios.delete(url)
        .then((response) => {
            td.closest('tr').remove();
            showMessage(response.data);
        })
        .catch(showFail);
}

function showMessage(data) {
    Swal.fire({
        position: 'center',
        icon: data.icon || 'info',
        title: data.title || data.message || '',
        showConfirmButton: false,
        timer: 1500,
    });
}

function showErrorMessages(errors) {
    Swal.fire({
        icon: 'error',
        title: t('خطأ في البيانات', 'Invalid data'),
        text: Object.values(errors).flat().join('\n'),
    });
}

// أي خطأ راجع من السيرفر
function showFail(error) {
    const data = error.response?.data;

    if (data?.errors) {
        showErrorMessages(data.errors);
    } else {
        showMessage({ icon: 'error', title: data?.title || data?.message || t('حدث خطأ', 'Something went wrong') });
    }
}

function clearForm() {
    document.querySelector('.panel form')?.reset();
}