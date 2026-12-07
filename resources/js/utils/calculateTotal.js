/**
 * Calculate the total price of items.
 *
 * @param {{ price: number }[]} items
 * @returns {number}
 */
export function calculateTotal(items) {
    return items.reduce(
        (total, item) => total + item.price,
        0
    );
}