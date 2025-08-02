<style>
html, body {
    height: 100%;
    margin: 0;
    padding: 0;
}

.wrapper {
    display: flex;
    flex-direction: column;
    min-height: 70vh;
}

/* Rodapé */
.footer {
    background-color: #007a53;
    color: #fff;
    padding: 40px 20px 20px;
    margin-top: auto;
    font-size: 0.9rem;
}

.footer .container {
    max-width: 1200px;
    margin: 0 auto;
}

.footer-row {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: space-between;
}

.footer-col {
    flex: 1 1 200px;
    min-width: 200px;
}

.footer-col h5 {
    font-size: 1.2rem;
    margin-bottom: 10px;
    color: #fff;
}

.footer-col p, 
.footer-col a {
    color: #ccc;
    text-decoration: none;
}

.footer-col a:hover {
    text-decoration: underline;
    color: #fff;
}

.footer-bottom {
    text-align: center;
    border-top: 1px solid #555;
    margin-top: 20px;
    padding-top: 10px;
    font-size: 0.8rem;
}
</style>


<body>
  <div class="wrapper">
    <footer class="footer">
        <div class="container">
            <div class="footer-row">
                <div class="footer-col">
                    <h5>SOS Veículos</h5>
                    <p>Seu portal de anúncios de veículos roubados e recuperados.</p>
                </div>
                <div class="footer-col">
                    <h5>Links Úteis</h5>
                    <ul>
                        <li><a href="quem_somos.php">Quem Somos</a></li>
                        <li><a href="#">Contatos</a></li>
                        <li><a href="#">Ajuda</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h5>Contato</h5>
                    <p>61 90808-0808<br>SOSveiculos@email.com</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> SOSveiculos. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>
  </div>
</body>
