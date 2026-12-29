<footer class="admin-footer mt-auto">
    <div class="container">
        <div class="admin-footer-main">
            <div>
                <a class="admin-footer-brand" href="/admin/">
                    Sales <span>Management</span>
                </a>
                <p class="admin-footer-description">
                    Trung tâm quản lý cửa hàng, đơn hàng và khách hàng.
                </p>
            </div>

            <nav class="admin-footer-links" aria-label="Liên kết quản trị">
                <a href="/admin/products/">Sản phẩm</a>
                <a href="/admin/orders/">Đơn hàng</a>
                <a href="/admin/customers/">Khách hàng</a>
                <a href="/">Trang chủ cửa hàng</a>
            </nav>
        </div>
    </div>
</footer>

<style>
    body {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .admin-footer {
        margin-top: 48px;
        border-top: 1px solid #e8edf4;
        background: #f4f6fa;
        color: #6f7a8d;
    }

    .admin-footer-main {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        align-items: end;
        gap: 32px;
        padding: 28px 0 20px;
    }

    .admin-footer-brand {
        display: inline-block;
        color: #17233a;
        font-size: 16px;
        font-weight: 750;
        letter-spacing: -0.35px;
        text-decoration: none;
    }

    .admin-footer-brand span {
        color: #2463eb;
    }

    .admin-footer-description {
        margin: 7px 0 0;
        font-size: 12px;
    }

    .admin-footer-links {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 8px 18px;
    }

    .admin-footer-links a {
        color: #69758a;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .admin-footer-links a:hover {
        color: #2463eb;
    }

    .admin-footer-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 14px 0;
        border-top: 1px solid #e2e7ef;
        font-size: 11px;
    }

    @media (max-width: 575.98px) {
        .admin-footer-main {
            grid-template-columns: 1fr;
            align-items: start;
            gap: 18px;
        }

        .admin-footer-links {
            justify-content: flex-start;
        }

        .admin-footer-bottom {
            align-items: flex-start;
            flex-direction: column;
            gap: 4px;
        }
    }
</style>

</body>
</html>