import asyncio
import logging
import os
import sys
import time
from aiogram import Bot, Dispatcher, html
from aiogram.client.default import DefaultBotProperties
from aiogram.enums import ParseMode
from aiogram.filters import Command
from aiogram.types import Message, BotCommand
import aiohttp
 
TOKEN = "8649258660:AAHN7wrDugfgfPG_2SSfgVXK2VimMj7a9Es"
API_BASE_URL = os.getenv("API_BASE_URL", "http://localhost").rstrip("/")
PRODUCT_TYPES_URL = os.getenv("PRODUCT_TYPES_URL", f"{API_BASE_URL}/api/telegram/product-types")
BUY_ORDER_URL = os.getenv("BUY_ORDER_URL", f"{API_BASE_URL}/api/telegram/buy-orders")
TELEGRAM_LOG_URL = os.getenv("TELEGRAM_LOG_URL", f"{API_BASE_URL}/api/telegram/log")
PRODUCT_TYPES_CACHE_TTL = int(os.getenv("PRODUCT_TYPES_CACHE_TTL", "0"))
 
dp = Dispatcher()
_product_types_cache = {
    "items": [],
    "expires_at": 0.0,
}
 
 
def _extract_name(entry):
    if isinstance(entry, str):
        return entry.strip()
    if isinstance(entry, dict):
        for key in ("name", "title", "product_type", "type"):
            value = entry.get(key)
            if isinstance(value, str) and value.strip():
                return value.strip()
    return ""
 
 
def _extract_price(entry):
    if not isinstance(entry, dict):
        return None
 
    for key in ("price", "unit_price", "sell_price", "buy_price", "amount"):
        value = entry.get(key)
        if isinstance(value, (int, float)):
            return value
        if isinstance(value, str) and value.strip():
            return value.strip()
    return None
 
 
def _format_price(price):
    if price is None:
        return "Price unavailable"
    if isinstance(price, int):
        return str(price)
    if isinstance(price, float):
        return f"{price:.2f}".rstrip("0").rstrip(".")
    return str(price)
 
 
def _parse_product_types(payload):
    raw_items = payload
    if isinstance(payload, dict):
        if isinstance(payload.get("data"), list):
            raw_items = payload["data"]
        elif isinstance(payload.get("product_types"), list):
            raw_items = payload["product_types"]
        elif isinstance(payload.get("items"), list):
            raw_items = payload["items"]
 
    if not isinstance(raw_items, list):
        return []
 
    parsed_items = []
    for item in raw_items:
        name = _extract_name(item)
        if name:
            parsed_items.append({
                "name": name,
                "price": _extract_price(item),
            })
 
    # Keep order but remove duplicates case-insensitively.
    unique_items = []
    seen = set()
    for item in parsed_items:
        key = item["name"].casefold()
        if key not in seen:
            seen.add(key)
            unique_items.append(item)
    return unique_items
 
 
async def get_product_types():
    now = time.monotonic()
    if (
        PRODUCT_TYPES_CACHE_TTL > 0
        and _product_types_cache["items"]
        and now < _product_types_cache["expires_at"]
    ):
        return _product_types_cache["items"]
 
    timeout = aiohttp.ClientTimeout(total=5)
    async with aiohttp.ClientSession(timeout=timeout) as session:
        async with session.get(PRODUCT_TYPES_URL) as response:
            if response.status >= 400:
                error_body = await response.text()
                raise RuntimeError(
                    f"HTTP {response.status} from product API: {error_body}"
                )
            payload = await response.json()
 
    parsed = _parse_product_types(payload)
    _product_types_cache["items"] = parsed
    _product_types_cache["expires_at"] = now + PRODUCT_TYPES_CACHE_TTL
    return parsed
 
 
def _usage_list(items):
    if not items:
        return ""
    return ", ".join(item["name"] for item in items[:20])
 
 
async def get_product_types_or_reply(message: Message):
    try:
        product_types = await get_product_types()
    except Exception as e:
        print(f"Product types API ERROR [{PRODUCT_TYPES_URL}]:", e)
        await message.answer("⚠️ Could not load product list from API. Please try again.")
        return None
 
    if not product_types:
        await message.answer("⚠️ Product list is empty right now.")
        return None
 
    return product_types
 
 
async def save_buy_order_or_reply(message: Message, item: str):
    payload = {
        "telegram_user_id": message.from_user.id if message.from_user else None,
        "username": message.from_user.username if message.from_user else None,
        "full_name": message.from_user.full_name if message.from_user else None,
        "item": item,
        "command": "buy",
        "chat_id": message.chat.id if message.chat else None,
        "message_id": message.message_id,
    }
 
    timeout = aiohttp.ClientTimeout(total=5)
    try:
        async with aiohttp.ClientSession(timeout=timeout) as session:
            async with session.post(BUY_ORDER_URL, json=payload) as response:
                response_text = await response.text()
                if response.status >= 400:
                    raise RuntimeError(
                        f"HTTP {response.status} from buy-order API: {response_text}"
                    )
                print(f"[BUY API] URL={BUY_ORDER_URL} STATUS={response.status} BODY={response_text}")
 
                try:
                    response_json = await response.json(content_type=None)
                except Exception:
                    response_json = None
 
                if isinstance(response_json, dict):
                    status_value = str(response_json.get("status", "")).lower()
                    if status_value and status_value != "saved":
                        raise RuntimeError(
                            f"Buy-order API returned unexpected status: {response_json}"
                        )
                return True
    except Exception as e:
        print(f"[BUY API] PAYLOAD={payload}")
        print(f"Buy order API ERROR [{BUY_ORDER_URL}]:", e)
        await message.answer("⚠️ Buy request received, but failed to save in Laravel.")
        return False
 
 
async def save_sell_order_or_reply(message: Message, item: str):
    payload = {
        "telegram_user_id": message.from_user.id if message.from_user else None,
        "username": message.from_user.username if message.from_user else None,
        "full_name": message.from_user.full_name if message.from_user else None,
        "item": item,
        "command": "sell",
        "chat_id": message.chat.id if message.chat else None,
        "message_id": message.message_id,
    }
 
    timeout = aiohttp.ClientTimeout(total=5)
    try:
        async with aiohttp.ClientSession(timeout=timeout) as session:
            async with session.post(BUY_ORDER_URL, json=payload) as response:
                response_text = await response.text()
                if response.status >= 400:
                    raise RuntimeError(
                        f"HTTP {response.status} from order API: {response_text}"
                    )
                print(f"[SELL API] URL={BUY_ORDER_URL} STATUS={response.status} BODY={response_text}")
 
                try:
                    response_json = await response.json(content_type=None)
                except Exception:
                    response_json = None
 
                if isinstance(response_json, dict):
                    status_value = str(response_json.get("status", "")).lower()
                    if status_value and status_value != "saved":
                        raise RuntimeError(
                            f"Sell-order API returned unexpected status: {response_json}"
                        )
                return True
    except Exception as e:
        print(f"[SELL API] PAYLOAD={payload}")
        print(f"Sell order API ERROR [{BUY_ORDER_URL}]:", e)
        await message.answer("⚠️ Sell request received, but failed to save in Laravel.")
        return False
 
 
async def validate_item_or_reply(message: Message, item: str, action: str):
    product_types = await get_product_types_or_reply(message)
    if not product_types:
        return None
 
    lookup = {entry["name"].casefold(): entry["name"] for entry in product_types}
    matched = lookup.get(item.casefold())
    if matched:
        return matched
 
    verb = "buy" if action == "buy" else "sell"
    await message.answer(
        f"❌ '{html.quote(item)}' is not in the product list.\n"
        f"Use one of: {html.code(_usage_list(product_types))}\n"
        f"Example: /{verb} <product_name>"
    )
    return None
 
# --- 1. HELP COMMAND ---
@dp.message(Command("help"))
async def help_handler(message: Message) -> None:
    print(f"[CMD] /help from @{message.from_user.username if message.from_user else 'unknown'}")
    help_text = (
        f"🤖 {html.bold('Farmpoint Bot Commands')}\n\n"
        f"/{html.code('start')} - Welcome message\n"
        f"/{html.code('but')}   - Place a buy order (alias: /buy)\n"
        f"/{html.code('sell')}  - Place a sell order\n"
        f"/{html.code('items')} - Show all available items\n"
        f"/{html.code('help')}  - Show this command list"
    )
    await message.answer(help_text)
 
 
@dp.message(Command("items"))
async def items_handler(message: Message):
    print(f"[CMD] /items from @{message.from_user.username if message.from_user else 'unknown'}")
    product_types = await get_product_types_or_reply(message)
    if not product_types:
        return
 
    lines = [
        f"• {html.quote(item['name'])} - {html.quote(_format_price(item['price']))}"
        for item in product_types
    ]
    await message.answer(
        f"📦 {html.bold('Available items')}\n\n" + "\n".join(lines)
    )
 
# --- 2. BUY/SELL COMMANDS ---
@dp.message(Command("buy", "but"))
async def buy_handler(message: Message):
    print(f"[CMD] /buy from @{message.from_user.username if message.from_user else 'unknown'}")
    text = (message.text or "").strip()
    parts = text.split(maxsplit=1)
 
    if len(parts) < 2 or not parts[1].strip():
        await message.answer("Usage: /but <item> (or /buy <item>)")
        return
 
    item = parts[1].strip()
    validated_item = await validate_item_or_reply(message, item, "buy")
    if not validated_item:
        return
 
    saved = await save_buy_order_or_reply(message, validated_item)
    if not saved:
        return
 
    print(
        f"\n[ACTION] {message.from_user.full_name} "
        f"(@{message.from_user.username}) wants to BUY: {validated_item}"
    )
    await message.answer(f"✅ Buy order saved for: {html.bold(validated_item)}")
 
@dp.message(Command("sell"))
async def sell_handler(message: Message):
    print(f"[CMD] /sell from @{message.from_user.username if message.from_user else 'unknown'}")
    text = (message.text or "").strip()
    parts = text.split(maxsplit=1)
 
    if len(parts) < 2 or not parts[1].strip():
        await message.answer("Usage: /sell <item>")
        return
 
    item = parts[1].strip()
    validated_item = await validate_item_or_reply(message, item, "sell")
    if not validated_item:
        return
 
    saved = await save_sell_order_or_reply(message, validated_item)
    if not saved:
        return
 
    print(
        f"\n[ACTION] {message.from_user.full_name} "
        f"(@{message.from_user.username}) wants to SELL: {validated_item}"
    )
    await message.answer(f"⚠️ Sell order saved for: {html.bold(validated_item)}")
 
# --- 3. AUTO-LOGGING (THE CATCH-ALL) ---
# NOTE: This MUST be below the commands, otherwise it blocks them.
 
@dp.message()
async def log_everything(message: Message):
    username = message.from_user.username or "No_Username"
    full_name = message.from_user.full_name
    text = message.text
 
    print("\n" + "="*30)
    print(f"👤 USER: {full_name}")
    print(f"🆔 @{username}")
    print(f"📄 MSG: {text}")
    print("="*30)
 
    try:
        async with aiohttp.ClientSession() as session:
            async with session.post(
                TELEGRAM_LOG_URL,
                json={
                    "username": username,
                    "full_name": full_name,
                    "message": text
                }
            ) as resp:
                response_text = await resp.text()
                # print("Laravel response:", response_text)
 
    except Exception as e:
        print(f"Laravel API ERROR [{TELEGRAM_LOG_URL}]:", e)
 
# Setting the "Menu" button inside Telegram UI
async def set_main_menu(bot: Bot):
    commands = [
        BotCommand(command="start", description="Start bot"),
        BotCommand(command="help", description="Show all commands"),
        BotCommand(command="items", description="Show available items"),
        BotCommand(command="but", description="Buy items"),
        BotCommand(command="sell", description="Sell items"),
    ]
    await bot.set_my_commands(commands)
 
async def main():
    if not TOKEN:
        raise RuntimeError("TELEGRAM_BOT_TOKEN is not set")

    bot = Bot(token=TOKEN, default=DefaultBotProperties(parse_mode=ParseMode.HTML))
    await set_main_menu(bot)
 
    print(">>> BOT IS LIVE! Send a message in Telegram to see output here. <<<")
    await dp.start_polling(bot)
 
if __name__ == "__main__":
    # We set this to CRITICAL so the terminal stays clean for your print statements
    logging.basicConfig(level=logging.CRITICAL, stream=sys.stdout)
    asyncio.run(main())