// Klasa reprezentująca pojedynczy element siatki
class GridItem {
    constructor(id, width, height) {
        this.id = id;
        this.width = width;
        this.height = height;
        this.element = this.createElement(); // Reprezentacja elementu na ekranie
        this.endEditBtn = null; // Referencja do przycisku kończącego edycje elementu

        this.initDraggable(); // Inicjalizacja zachowań do przeciągania
        this.initDoubleClick(); // Inicjalizacja funkcji po podwójnym kliknięciu
    }
  
    // Metoda tworząca element DOM z unikalnym ID
    createElement() {
        const item = document.createElement('div');

        item.classList.add('item');
        item.textContent = `Item ${this.id}`;
        item.style.gridColumn = `1 / ${this.width + 1}`;
        item.style.gridRow = `1 /${this.height + 1}`;
        item.draggable = true;

        return item;
    }

    // Inicjacja zachowań do przeciągania
    initDraggable() {
        this.element.addEventListener('dragstart', (event) => this.onDragStart(event));
        this.element.addEventListener('dragend', (event) => this.onDragEnd(event));
    }

    // Co się wydarzy po rozpoczęciu przeciągania
    onDragStart(event) {
        const { startX, startY } = this.getCoordinates(event);

        event.dataTransfer.setData('text/plain', this.id); // Przekazuje ID elementu
        event.dataTransfer.setData('startX', startX); // Współrzędna X kliknięcia
        event.dataTransfer.setData('startY', startY); // Współrzędna Y kliknięcia
        event.target.classList.add('dragging'); // Dodaje klasę stylizującą podczas przeciągania
    }

    // Co się wydarzy po zakończeniu przeciągania
    onDragEnd(event) {
        event.target.classList.remove('dragging'); // Usuwa klasę po zakończeniu przeciągania
    }

    // Sprawdź, na którym "bloku" użytkownik rozpoczął przeciąganie
    getCoordinates(event) {
        const rect = this.element.getBoundingClientRect();
        const startX = Math.floor((event.clientX - rect.left)/100 + 1);
        const startY = Math.floor((event.clientY - rect.top)/100 + 1);

        return { startX, startY };
    }

    // Inicjalizacja funkcji po podwójnym kliknięciu
    initDoubleClick() {
        this.element.addEventListener('dblclick', () => {
            this.onDoubleClick();
        });
    }

    // Funkcja, która jest wywoływana po podwójnym kliknięciu
    onDoubleClick() {
        this.element.classList.add('active'); // Dodajemy klasę .active po podwójnym kliknięciu
        this.element.contentEditable = true;  // Ustawiamy tryb edycji
        this.element.focus(); // Ustawiamy fokus na elemencie

        // Tworzymy przycisk zakończenia edycji
        if (!this.endEditBtn) {
            this.endEditBtn = this.createEndEditButton();
            this.element.appendChild(this.endEditBtn); // Dodajemy przycisk do elementu
        }
    }

    // Funkcja tworząca przycisk endEdit w prawym górnym rogu
    createEndEditButton() {
        const button = document.createElement('button');
        button.textContent = 'X';
        button.classList.add('end-edit-button'); // Dodajemy klasę do stylizacji
        button.addEventListener('click', () => this.exitEditMode()); // Po kliknięciu kończymy edycję
        return button;
    }

    // Funkcja kończąca tryb edycji
    exitEditMode() {
        this.element.contentEditable = false;  // Wyłączamy tryb edycji
        this.element.classList.remove('active'); // Usuwamy klasę .active

        // Usuwamy przycisk OK
        if (this.endEditBtn) {
            this.element.removeChild(this.endEditBtn);
            this.endEditBtn = null;
        }
    }
}
  
// Klasa zarządzająca całą siatką
class Grid {
    constructor(containerSelector) {
        this.container = document.querySelector(containerSelector);
        this.itemCount = this.container.childElementCount; // Liczba istniejących elementów w siatce
        this.gridItems = [];
        this.initDragEvents();
    }
  
    // Metoda dodająca nowy element do siatki
    addItem(width, height) {
        this.itemCount++; // Zwiększamy licznik
        const newItem = new GridItem(this.itemCount, width, height); // Tworzymy nowy obiekt GridItem
        this.gridItems.push(newItem);
        this.container.appendChild(newItem.element); // Dodajemy jego element DOM do kontenera
    }

    // Inicjalizacja obsługi przeciągania w siatce
    initDragEvents() {
        this.container.addEventListener('dragover', (event) => this.onDragOver(event));
        this.container.addEventListener('drop', (event) => this.onDrop(event));
    }

    // Obsługa zdarzenia dragover
    onDragOver(event) {
        event.preventDefault(); // Konieczne, aby umożliwić upuszczenie
    }

    // Obsługa zdarzenia drop
    onDrop(event) {
        event.preventDefault();
        
        const { id, startX, startY } = this.getTransferData(event);
        const draggedItem = this.container.querySelector(`.item:nth-child(${id})`);
        
        if (draggedItem) {
            const {width, height, adjustedColumn, adjustedRow} = this.calculetDropPosition(event, id, startX, startY);

            draggedItem.style.gridColumn = `${adjustedColumn} / ${adjustedColumn + width}`; // Ustawiamy kolumny i ich szerokość (span)
            draggedItem.style.gridRow = `${adjustedRow} / ${adjustedRow + height}`;      // Ustawiamy wiersze i ich wysokość (span)
        }
    }

    // Funkcja odczytująca wszystkie przesyłane w dataTransfer dane.
    getTransferData(event) {
        const id = event.dataTransfer.getData('text/plain');
        const startX = event.dataTransfer.getData('startX') - 1;
        const startY = event.dataTransfer.getData('startY') - 1;

        return { id, startX, startY };
    }

    // Obliczamy rozmiar oraz położenie elementu
    calculetDropPosition(event, id, startX, startY) {
        // Obliczamy wiersz i kolumnę, w której upuszczono element
        const rect = this.container.getBoundingClientRect(); // Współrzędne kontenera siatki
        const x = event.clientX - rect.left; // Pozycja X kursora w kontenerze
        const y = event.clientY - rect.top; // Pozycja Y kursora w kontenerze

        // Zakładamy, że każdy element siatki ma 100px szerokości i wysokości
        const column = Math.floor(x / 100) + 1 - startX; // Obliczamy kolumnę na podstawie pozycji X, pomniejszona o pozycję na której użytkownik zaczął przeciągać element
        const row = Math.floor(y / 100) + 1 - startY; // Obliczamy wiersz na podstawie pozycji Y, pomniejszona o pozycję na której użytkownik zaczął przeciągać element

        // Pobieramy wymiary elementu, jeśli są większe niż 1x1
        const itemObj = this.gridItems.find(item => item.id == id);
        const width = itemObj.width || 1; // Domyślnie szerokość to 1, jeśli brak wartości
        const height = itemObj.height || 1; // Domyślnie wysokość to 1, jeśli brak wartości
        
        const maxColumn = Math.floor(this.container.offsetWidth / 100);
        const adjustedColumn = Math.min(column, maxColumn - width + 1);
        const adjustedRow = Math.max(1, row);

        return {width, height, adjustedColumn, adjustedRow}
    }
}
  
// Inicjalizujemy siatkę i obsługujemy przycisk "Dodaj"
const grid = new Grid('.container');
const addButton = document.getElementById('addButton');
const sizeDialog = document.getElementById('sizeDialog');
const confirmButton = document.getElementById('confirmButton');

// Funkcja do otwierania okna dialogowego
addButton.addEventListener('click', () => {
    sizeDialog.style.display = 'block';
});

// Funkcja do zamykania okna dialogowego po potwierdzeniu
confirmButton.addEventListener('click', () => {
    sizeDialog.style.display = 'none';

    // Przykładowe odczytanie wartości szerokości i wysokości
    const width = parseInt(document.getElementById('width').value, 10);
    const height = parseInt(document.getElementById('height').value, 10);
    
    grid.addItem(width, height);
});

grid.addItem(3, 2);